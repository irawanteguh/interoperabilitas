<?php

namespace App\Controllers\Restapi\Satusehat\Observation;

use App\Controllers\BaseController;
use App\Libraries\SatusehatClient;
use App\Models\Satusehat\DiagnosticReportModel;
use App\Models\Satusehat\ResourceLogModel;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Satusehat;

class PostObservation extends BaseController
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

    public function ObservationRAD(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $resultmodels = $this->diagnosticReportModel->observasiradiologi($this->environment);

        if ($resultmodels === []) {
            return $this->response->setJSON([
                'message' => 'Tidak ada Observation radiologi yang perlu diproses.',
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
            $result['resource_type']   = 'Observation';
            $result['satusehat_id']    = null;
            $result['upstream_status'] = null;

            if (! $this->isDevelopment) {
                $data['patient']['reference']   = 'Patient/' . $listdata->PATIENT_ID;
                $data['performer']['reference'] = 'Practitioner/' . $listdata->PRACTITIONER_ID;
            } else {
                $orderResponse = $this->satusehatClient->get('ServiceRequest/' . $listdata->SERVICE_REQUEST_ID);
                $orderStatus = $orderResponse->getStatusCode();

                if ($orderStatus === 429) {
                    $this->setRateLimitResult($orderResponse, $result);
                    $batchResults[] = $result;
                    break;
                }

                $order = json_decode($orderResponse->getBody());
                $subject = $order->subject->reference ?? '';
                $performer = $order->performer[0]->reference ?? '';

                if ($orderStatus !== 200 || ($order->resourceType ?? null) !== 'ServiceRequest' || ($order->id ?? null) !== $listdata->SERVICE_REQUEST_ID || ($order->encounter->reference ?? null) !== 'Encounter/' . $listdata->ENCOUNTER_ID || ! preg_match('~^Patient/[A-Za-z0-9.-]{1,64}$~D', $subject) || ! preg_match('~^Practitioner/[A-Za-z0-9.-]{1,64}$~D', $performer)) {
                    $result['status']          = 'Upstream Error';
                    $result['message']         = 'Referensi ServiceRequest sandbox tidak lengkap atau tidak cocok. HTTP ' . $orderStatus . '.';
                    $result['upstream_status'] = $orderStatus;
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

            $body['resourceType'] = 'Observation';
            $body['identifier'] = [
                [
                    'system' => 'http://sys-ids.kemkes.go.id/observation/' . $this->organizationId,
                    'value' => $identifier,
                ],
            ];
            $body['status'] = 'final';
            $body['category'] = [
                [
                    'coding' => [
                        [
                            'system' => 'http://terminology.hl7.org/CodeSystem/observation-category',
                            'code' => 'imaging',
                            'display' => 'Imaging',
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
            $body['valueString'] = trim($conclusion);

            $response = $this->satusehatClient->post('Observation', $body);
            $responsecode = $response->getStatusCode();
            $resource = json_decode($response->getBody());

            if ($responsecode === 429) {
                $this->setRateLimitResult($response, $result);
                $batchResults[] = $result;
                break;
            }

            $result['upstream_status'] = $responsecode;

            if (env('DEBUG', false) === true) {
                return $this->response->setJSON($body);
            }

            if ($responsecode < 200 || $responsecode >= 300 || ($resource->resourceType ?? null) !== 'Observation' || empty($resource->id)) {
                $result['status'] = 'Upstream Error';
                $result['message'] = 'Pengiriman Observation gagal. HTTP ' . $responsecode . '.';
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
            $result['message']         = $saved ? 'Observation berhasil dikirim dan log tersimpan.' : 'Observation sudah dibuat, tetapi log gagal disimpan. Periksa sebelum mengirim ulang.';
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
