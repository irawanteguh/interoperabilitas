<?php

namespace App\Controllers\Restapi\Satusehat\DiagnosticReport;

use App\Controllers\BaseController;
use App\Libraries\SatusehatClient;
use App\Models\Satusehat\DiagnosticReportModel;
use App\Models\Satusehat\ResourceLogModel;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Satusehat;

class PostDiagnosticReport extends BaseController
{
    private DiagnosticReportModel $diagnosticReportModel;
    private ResourceLogModel $resourceLogModel;
    private SatusehatClient $satusehatClient;
    private string $environment;
    private bool $isDevelopment;
    private string $organizationId;

    public function __construct()
    {
        $this->diagnosticReportModel = new DiagnosticReportModel();
        $this->resourceLogModel = new ResourceLogModel();
        $this->satusehatClient = new SatusehatClient();
        $this->environment = env('CI_ENVIRONMENT');
        $this->isDevelopment = $this->environment === 'development';
        $this->organizationId = (new Satusehat())->organizationId;
    }

    public function DiagnosticReportRAD(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $resultmodels = $this->diagnosticReportModel->laporanradiologi($this->environment);

        if ($resultmodels === []) {
            return $this->response->setJSON([
                'message' => 'Tidak ada DiagnosticReport radiologi yang perlu diproses.',
                'results' => [],
            ]);
        }

        $batchResults = [];

        foreach ($resultmodels as $listdata) {
            $result     = [];
            $body       = [];
            $data       = [];
            $identifier = $listdata->TRANS_CO . '-' . $listdata->TEST_ID;

            $result['episode_id']      = $listdata->EPISODE_ID;
            $result['resource_type']   = 'DiagnosticReport';
            $result['satusehat_id']    = null;
            $result['upstream_status'] = null;

            $observationReference = 'Observation/' . $listdata->OBSERVATION_ID;
            if (! $this->isDevelopment) {
                $data['patient']['reference']   = 'Patient/' . $listdata->PATIENT_ID;
                $data['performer']['reference'] = 'Practitioner/' . $listdata->PRACTITIONER_ID;
            } else {
                $observationResponse = $this->satusehatClient->get($observationReference);
                $observationStatus = $observationResponse->getStatusCode();

                if ($observationStatus === 429) {
                    $this->setRateLimitResult($observationResponse, $result);
                    $batchResults[] = $result;
                    break;
                }

                $observation = json_decode($observationResponse->getBody());
                $subject = $observation->subject->reference ?? '';
                $performer = $observation->performer[0]->reference ?? '';
                if ($observationStatus !== 200 || ($observation->resourceType ?? null) !== 'Observation' || ($observation->id ?? null) !== $listdata->OBSERVATION_ID || ($observation->encounter->reference ?? null) !== 'Encounter/' . $listdata->ENCOUNTER_ID || ($observation->basedOn[0]->reference ?? null) !== 'ServiceRequest/' . $listdata->SERVICE_REQUEST_ID || ! preg_match('~\APatient/[A-Za-z0-9.-]{1,64}\z~', $subject) || ! preg_match('~\APractitioner/[A-Za-z0-9.-]{1,64}\z~', $performer)) {
                    $result['status']          = 'Upstream Error';
                    $result['message']         = 'Referensi Observation sandbox tidak lengkap atau tidak cocok. HTTP ' . $observationStatus . '.';
                    $result['upstream_status'] = $observationStatus;
                    $batchResults[] = $result;
                    continue;
                }

                $data['patient']['reference']   = $subject;
                $data['performer']['reference'] = $performer;
            }

            $conclusion = $listdata->CONCLUSION;
            if (is_object($conclusion) && is_callable([$conclusion, 'load'])) {
                $conclusion = $conclusion->load();
            }

            if (! is_string($conclusion) || trim($conclusion) === '') {
                $result['status']  = 'Invalid Data';
                $result['message'] = 'Kesimpulan radiologi dari RIS_OUT kosong atau tidak dapat dibaca.';
                $batchResults[] = $result;
                continue;
            }

            $body['resourceType'] = 'DiagnosticReport';
            $body['identifier'] = [
                [
                    'system' => 'http://sys-ids.kemkes.go.id/diagnostic/' . $this->organizationId . '/rad',
                    'use' => 'official',
                    'value' => $identifier,
                ],
            ];
            $body['status'] = 'final';
            $body['category'] = [
                [
                    'coding' => [
                        [
                            'system' => 'http://terminology.hl7.org/CodeSystem/v2-0074',
                            'code' => 'RAD',
                            'display' => 'Radiology',
                        ],
                    ],
                ],
            ];
            $body['code'] = [
                'coding' => [
                    [
                        'system' => 'http://loinc.org',
                        'code' => $listdata->LOINC_CODE,
                        'display' => $listdata->LOINC_DISPLAY,
                    ],
                ],
            ];
            $body['subject'] = [
                'reference' => $data['patient']['reference'],
            ];
            $body['encounter'] = [
                'reference' => 'Encounter/' . $listdata->ENCOUNTER_ID,
            ];
            $body['effectiveDateTime'] = $listdata->EFFECTIVE_DATETIME;
            $body['issued'] = $listdata->ISSUED;
            $body['performer'] = [
                [
                    'reference' => $data['performer']['reference'],
                ],
                [
                    'reference' => 'Organization/' . $this->organizationId,
                ],
            ];
            $body['basedOn'] = [
                [
                    'reference' => 'ServiceRequest/' . $listdata->SERVICE_REQUEST_ID,
                ],
            ];
            $body['result'] = [
                [
                    'reference' => $observationReference,
                ],
            ];
            $body['conclusion'] = trim($conclusion);

            $response = $this->satusehatClient->post('DiagnosticReport', $body);
            $responsecode = $response->getStatusCode();
            $resource = json_decode($response->getBody());

            if ($responsecode === 429) {
                $this->setRateLimitResult($response, $result);
                $batchResults[] = $result;
                break;
            }

            $result['upstream_status'] = $responsecode;

            if (env('DEBUG', false) === true) {
                return $this->response->setJSON($resource);
            }

            if ($responsecode < 200 || $responsecode >= 300 || ($resource->resourceType ?? null) !== 'DiagnosticReport' || empty($resource->id)) {
                $result['status'] = 'Upstream Error';
                $result['message'] = 'Pengiriman DiagnosticReport gagal. HTTP ' . $responsecode . '.';
                $batchResults[] = $result;
                continue;
            }

            $saved = $this->resourceLogModel->saveResource(
                $listdata,
                $body,
                $resource,
                $responsecode,
                $this->environment,
                '1'
            );

            $result['status']          = $saved ? 'Success' : 'Log Failed';
            $result['message']         = $saved ? 'DiagnosticReport berhasil dikirim dan log tersimpan.' : 'DiagnosticReport sudah dibuat, tetapi log gagal disimpan. Periksa sebelum mengirim ulang.';
            $result['upstream_status'] = $responsecode;
            $result['episode_id']      = $listdata->EPISODE_ID ?? null;
            $result['resource_type']   = $resource->resourceType;
            $result['satusehat_id']    = $resource->id;

            $batchResults[] = $result;
        }

        return $this->response->setJSON([
            'results' => $batchResults,
        ]);
    }
}
