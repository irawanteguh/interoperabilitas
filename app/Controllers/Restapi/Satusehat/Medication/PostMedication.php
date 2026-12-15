<?php

namespace App\Controllers\Restapi\Satusehat\Medication;

use App\Controllers\BaseController;
use App\Libraries\SatusehatClient;
use App\Libraries\SatusehatResourceRecovery;
use App\Models\Satusehat\MedicationModel;
use App\Models\Satusehat\ResourceLogModel;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Satusehat;

class PostMedication extends BaseController
{
    private MedicationModel $medicationModel;
    private ResourceLogModel $resourceLogModel;
    private SatusehatClient $satusehatClient;
    private SatusehatResourceRecovery $resourceRecovery;
    private string $environment;
    private string $organizationId;

    public function __construct()
    {
        $this->medicationModel = new MedicationModel();
        $this->resourceLogModel = new ResourceLogModel();
        $this->satusehatClient = new SatusehatClient();
        $this->resourceRecovery = new SatusehatResourceRecovery($this->satusehatClient);
        $this->environment = env('CI_ENVIRONMENT');
        $this->organizationId = (new Satusehat())->organizationId;
    }

    public function OrderNonaRacikan(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $resultmodels = $this->medicationModel->ordernonracikan($this->environment);

        if ($resultmodels === []) {
            return $this->response->setJSON([
                'message' => 'Tidak ada order obat nonracikan yang perlu diproses.',
                'results' => [],
            ]);
        }

        $batchResults = [];

        foreach ($resultmodels as $listdata) {
            $result = [];
            $body = [];
            $identifier = $listdata->EPISODE_ID . '-' . $listdata->TRANS_CO . '-' . $listdata->OBAT_ID;

            $result['episode_id']      = $listdata->EPISODE_ID;
            $result['resource_type']   = 'Medication';
            $result['satusehat_id']    = null;
            $result['upstream_status'] = null;

            $body['resourceType'] = 'Medication';
            $body['meta'] = [
                'profile' => [
                    'https://fhir.kemkes.go.id/r4/StructureDefinition/Medication',
                ],
            ];
            $body['identifier'] = [
                [
                    'system' => 'http://sys-ids.kemkes.go.id/medication/' . $this->organizationId,
                    'use' => 'official',
                    'value' => $identifier,
                ],
            ];
            $body['code'] = [
                'coding' => [
                    [
                        'system' => 'http://sys-ids.kemkes.go.id/kfa',
                        'code' => (string) $listdata->KFAID,
                        'display' => $listdata->POANAME,
                    ],
                ],
            ];
            $body['status'] = 'active';
            $body['extension'] = [
                [
                    'url' => 'https://fhir.kemkes.go.id/r4/StructureDefinition/MedicationType',
                    'valueCodeableConcept' => [
                        'coding' => [
                            [
                                'system' => 'http://terminology.kemkes.go.id/CodeSystem/medication-type',
                                'code' => 'NC',
                                'display' => 'Non-compound',
                            ],
                        ],
                    ],
                ],
            ];


            $response = $this->satusehatClient->post('Medication', $body);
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
            $isDuplicate = false;
            $getUrl = null;
            $messages = [];
            if (($resource->resourceType ?? null) === 'OperationOutcome') {
                foreach (is_array($issues) ? $issues : [] as $issue) {
                    $detail = trim(($issue->details->text ?? $issue->code ?? '') . ' ' . ($issue->diagnostics ?? ''));
                    if ($detail !== '') {
                        $messages[] = $detail;
                    }
                    if (($issue->code ?? null) === 'duplicate') {
                        $isDuplicate = true;
                    }
                }
            }

            if ($isDuplicate) {
                [$lookup, $existing] = $this->resourceRecovery->findMedication($body);
                $lookupStatus = $lookup->getStatusCode();
                if ($lookupStatus === 429) {
                    $this->setRateLimitResult($lookup, $result);
                    $batchResults[] = $result;
                    break;
                }

                $result['upstream_status'] = $lookupStatus;
                if ($existing === null) {
                    $result['status']  = 'Check Failed';
                    $result['message'] = 'Medication belum ditemukan secara unik dengan identifier order dan kode KFA yang sama. HTTP pencarian ' . $lookupStatus . '.';
                    $batchResults[] = $result;
                    continue;
                }

                $resource = $existing;
                $responsecode = $lookupStatus;
                $getUrl = $this->satusehatClient->getLastGetUrl($lookup);
            }

            if ($responsecode < 200 || $responsecode >= 300 || ($resource->resourceType ?? null) !== 'Medication' || ! is_string($resource->id ?? null) || $resource->id === '') {
                $detail = implode(' | ', $messages);
                $result['status']  = 'Upstream Error';
                $result['message'] = 'Pengiriman Medication gagal. HTTP ' . $responsecode . '.' . ($detail !== '' ? ' ' . substr($detail, 0, 150) : '');
                $batchResults[] = $result;
                continue;
            }

            $saved = $this->resourceLogModel->saveResource(
                $listdata,
                $body,
                $resource,
                $responsecode,
                $this->environment,
                (string) $listdata->JENIS,
                $getUrl
            );

            $result['status']          = $saved ? 'Success' : 'Log Failed';
            $result['message']         = $saved ? 'Medication tersedia di SATUSEHAT dan log tersimpan.' : 'Medication tersedia di SATUSEHAT, tetapi log gagal disimpan. Periksa sebelum mengirim ulang.';
            $result['upstream_status'] = $responsecode;
            $result['satusehat_id']    = $resource->id;
            $batchResults[] = $result;
        }

        return $this->response->setJSON([
            'results' => $batchResults,
        ]);
    }
}
