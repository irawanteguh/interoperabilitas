<?php

namespace App\Controllers\Restapi\Satusehat\DiagnosticReport;

use App\Controllers\BaseController;
use App\Libraries\SatusehatClient;
use App\Libraries\SatusehatResourceRecovery;
use App\Models\Satusehat\DiagnosticReportModel;
use App\Models\Satusehat\ResourceLogModel;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Satusehat;

class PostDiagnosticReport extends BaseController
{
    private DiagnosticReportModel $diagnosticReportModel;
    private ResourceLogModel $resourceLogModel;
    private SatusehatClient $satusehatClient;
    private SatusehatResourceRecovery $resourceRecovery;
    private string $environment;
    private bool $isDevelopment;
    private string $organizationId;

    public function __construct()
    {
        $this->diagnosticReportModel = new DiagnosticReportModel();
        $this->resourceLogModel = new ResourceLogModel();
        $this->satusehatClient = new SatusehatClient();
        $this->resourceRecovery = new SatusehatResourceRecovery($this->satusehatClient);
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

            $encounterReference = 'Encounter/' . $listdata->ENCOUNTER_ID;
            $encounterResponse = $this->satusehatClient->get($encounterReference);
            $encounterStatus = $encounterResponse->getStatusCode();

            if ($encounterStatus === 429) {
                $this->setRateLimitResult($encounterResponse, $result);
                $batchResults[] = $result;
                break;
            }

            $encounter = json_decode($encounterResponse->getBody());
            $subject = $encounter->subject->reference ?? '';

            if ($encounterStatus !== 200 || ($encounter->resourceType ?? null) !== 'Encounter' || ($encounter->id ?? null) !== $listdata->ENCOUNTER_ID || ! is_string($subject) || ! preg_match('~^Patient/[A-Za-z0-9.-]{1,64}$~D', $subject)) {
                $result['status']          = 'Upstream Error';
                $result['message']         = 'Referensi pasien pada Encounter tidak lengkap atau tidak cocok. HTTP ' . $encounterStatus . '.';
                $result['upstream_status'] = $encounterStatus;
                $batchResults[] = $result;
                continue;
            }

            $observationReference = 'Observation/' . $listdata->OBSERVATION_ID;
            if (! $this->isDevelopment) {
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
                $performer = $observation->performer[0]->reference ?? '';
                if ($observationStatus !== 200 || ($observation->resourceType ?? null) !== 'Observation' || ($observation->id ?? null) !== $listdata->OBSERVATION_ID || ($observation->encounter->reference ?? null) !== $encounterReference || ($observation->basedOn[0]->reference ?? null) !== 'ServiceRequest/' . $listdata->SERVICE_REQUEST_ID || ($observation->subject->reference ?? null) !== $subject || ! is_string($performer) || ! preg_match('~\APractitioner/[A-Za-z0-9.-]{1,64}\z~', $performer)) {
                    $result['status']          = 'Upstream Error';
                    $result['message']         = 'Referensi Observation sandbox tidak lengkap atau tidak cocok. HTTP ' . $observationStatus . '.';
                    $result['upstream_status'] = $observationStatus;
                    $batchResults[] = $result;
                    continue;
                }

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
                'reference' => $subject,
            ];
            $body['encounter'] = [
                'reference' => $encounterReference,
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

            $issues = $resource->issue ?? [];
            $messages = [];
            $isDuplicate = false;
            $getUrl = null;
            if (($resource->resourceType ?? null) === 'OperationOutcome') {
                foreach (is_array($issues) ? $issues : [] as $issue) {
                    $text = $issue->details->text ?? $issue->code ?? '';
                    $diagnostics = $issue->diagnostics ?? '';
                    $detail = trim($text . ' ' . $diagnostics);
                    if ($detail !== '') {
                        $messages[] = $detail;
                    }

                    if (($issue->code ?? null) === 'duplicate' || ($responsecode === 400 && strpos($detail, 'Found duplicate: DiagnosticReport (RuleNumber: 20002)') !== false)) {
                        $isDuplicate = true;
                    }
                }
            }

            if ($isDuplicate) {
                [$lookup, $existing] = $this->resourceRecovery->findDiagnosticReport($listdata->ENCOUNTER_ID, $body);
                $lookupStatus = $lookup->getStatusCode();
                if ($lookupStatus === 429) {
                    $this->setRateLimitResult($lookup, $result);
                    $batchResults[] = $result;
                    break;
                }

                if ($existing === null) {
                    $result['status']  = 'Check Failed';
                    $result['message'] = 'DiagnosticReport belum ditemukan secara unik dengan Encounter, pasien, dan identifier yang sama. HTTP pencarian ' . $lookupStatus . '.';
                    $batchResults[] = $result;
                    continue;
                }

                $resource = $existing;
                $responsecode = $lookupStatus;
                $getUrl = $this->satusehatClient->getLastGetUrl($lookup);
            }

            if ($responsecode < 200 || $responsecode >= 300 || ($resource->resourceType ?? null) !== 'DiagnosticReport' || empty($resource->id)) {
                $detail = implode(' | ', $messages);
                $result['status']  = 'Upstream Error';
                $result['message'] = 'Pengiriman DiagnosticReport gagal. HTTP ' . $responsecode . '.' . ($detail !== '' ? ' ' . substr($detail, 0, 150) : '');
                $batchResults[] = $result;
                continue;
            }

            $saved = $this->resourceLogModel->saveResource(
                $listdata,
                $body,
                $resource,
                $responsecode,
                $this->environment,
                '1',
                $getUrl
            );

            $result['status']          = $saved ? 'Success' : 'Log Failed';
            $result['message']         = $saved ? 'DiagnosticReport berhasil dikirim dan log tersimpan.' : 'DiagnosticReport sudah dibuat, tetapi log gagal disimpan. Periksa sebelum mengirim ulang.';
            if ($isDuplicate) {
                $result['message'] = $saved ? 'DiagnosticReport yang sudah ada di SATUSEHAT berhasil dicatat di log.' : 'DiagnosticReport yang sudah ada ditemukan, tetapi log gagal disimpan.';
            }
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
