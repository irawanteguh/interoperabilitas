<?php

namespace App\Controllers\Restapi\Satusehat\Observation;

use App\Controllers\BaseController;
use App\Libraries\SatusehatClient;
use App\Libraries\SatusehatResourceRecovery;
use App\Models\Satusehat\ObservationModel;
use App\Models\Satusehat\ResourceLogModel;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Satusehat;

class PostObservation extends BaseController
{
    private ObservationModel $observationModel;
    private ResourceLogModel $resourceLogModel;
    private SatusehatClient $satusehatClient;
    private SatusehatResourceRecovery $resourceRecovery;
    private string $environment;
    private bool $isDevelopment;
    private string $organizationId;

    public function __construct()
    {
        $this->observationModel = new ObservationModel();
        $this->resourceLogModel = new ResourceLogModel();
        $this->satusehatClient = new SatusehatClient();
        $this->resourceRecovery = new SatusehatResourceRecovery($this->satusehatClient);
        $this->environment = env('CI_ENVIRONMENT');
        $this->isDevelopment = $this->environment === 'development';
        $this->organizationId = (new Satusehat())->organizationId;
    }

    public function ObservationRAD(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $resultmodels = $this->observationModel->observasiradiologi($this->environment);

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

            if (! $this->isDevelopment) {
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
                $performer = $order->performer[0]->reference ?? '';

                if ($orderStatus !== 200 || ($order->resourceType ?? null) !== 'ServiceRequest' || ($order->id ?? null) !== $listdata->SERVICE_REQUEST_ID || ($order->encounter->reference ?? null) !== $encounterReference || ($order->subject->reference ?? null) !== $subject || ! is_string($performer) || ! preg_match('~^Practitioner/[A-Za-z0-9.-]{1,64}$~D', $performer)) {
                    $result['status']          = 'Upstream Error';
                    $result['message']         = 'Referensi ServiceRequest sandbox tidak lengkap atau tidak cocok. HTTP ' . $orderStatus . '.';
                    $result['upstream_status'] = $orderStatus;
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
            $body['partOf'] = [
                [
                    'reference' => 'Procedure/' . $listdata->PROCEDURE_ID,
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

                    if (($issue->code ?? null) === 'duplicate' || ($responsecode === 400 && strpos($detail, 'Found duplicate: Observation (RuleNumber: 20002)') !== false)) {
                        $isDuplicate = true;
                    }
                }
            }

            if ($isDuplicate) {
                [$lookup, $existing] = $this->resourceRecovery->findObservation($body);
                $lookupStatus = $lookup->getStatusCode();
                if ($lookupStatus === 429) {
                    $this->setRateLimitResult($lookup, $result);
                    $batchResults[] = $result;
                    break;
                }

                if ($existing === null) {
                    $result['status']  = 'Check Failed';
                    $result['message'] = 'Observation belum ditemukan secara unik dengan Encounter, pasien, ServiceRequest, dan identifier yang sama. HTTP pencarian ' . $lookupStatus . '.';
                    $batchResults[] = $result;
                    continue;
                }

                $resource = $existing;
                $responsecode = $lookupStatus;
                $getUrl = $this->satusehatClient->getLastGetUrl($lookup);
            }

            if ($responsecode < 200 || $responsecode >= 300 || ($resource->resourceType ?? null) !== 'Observation' || empty($resource->id)) {
                $detail = implode(' | ', $messages);
                $result['status']  = 'Upstream Error';
                $result['message'] = 'Pengiriman Observation gagal. HTTP ' . $responsecode . '.' . ($detail !== '' ? ' ' . substr($detail, 0, 150) : '');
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
            $result['message']         = $saved ? 'Observation berhasil dikirim dan log tersimpan.' : 'Observation sudah dibuat, tetapi log gagal disimpan. Periksa sebelum mengirim ulang.';
            if ($isDuplicate) {
                $result['message'] = $saved ? 'Observation yang sudah ada di SATUSEHAT berhasil dicatat di log.' : 'Observation yang sudah ada ditemukan, tetapi log gagal disimpan.';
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
