<?php

namespace App\Controllers\Restapi\Satusehat\Specimen;

use App\Controllers\BaseController;
use App\Libraries\SatusehatClient;
use App\Libraries\SatusehatResourceRecovery;
use App\Models\Satusehat\SpecimenModel;
use App\Models\Satusehat\ResourceLogModel;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Satusehat;

class PostSpecimen extends BaseController
{
    private SpecimenModel $specimenModel;
    private ResourceLogModel $resourceLogModel;
    private SatusehatClient $satusehatClient;
    private SatusehatResourceRecovery $resourceRecovery;
    private string $environment;
    private string $organizationId;

    public function __construct()
    {
        $this->specimenModel = new SpecimenModel();
        $this->resourceLogModel = new ResourceLogModel();
        $this->satusehatClient = new SatusehatClient();
        $this->resourceRecovery = new SatusehatResourceRecovery($this->satusehatClient);
        $this->environment = env('CI_ENVIRONMENT');
        $this->organizationId = (new Satusehat())->organizationId;
    }

    public function SpecimenLAB(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $resultmodels = $this->specimenModel->specimenlab($this->environment);

        if ($resultmodels === []) {
            return $this->response->setJSON([
                'message' => 'Tidak ada Specimen laboratorium yang perlu diproses.',
                'results' => [],
            ]);
        }

        $batchResults = [];

        foreach ($resultmodels as $listdata) {
            $result = [];
            $body = [];
            $identifier = (string) $listdata->IDENTIFIER;

            $result['episode_id']      = $listdata->EPISODE_ID;
            $result['resource_type']   = 'Specimen';
            $result['satusehat_id']    = null;
            $result['upstream_status'] = null;

            if (empty($listdata->TYPE_CODE) || empty($listdata->COLLECTION_CODE)) {
                $result['status'] = 'Invalid Data';
                $result['message'] = 'Mapping SNOMED CT jenis atau metode pengambilan spesimen belum lengkap.';
                $batchResults[] = $result;
                continue;
            }


            $encounterReference = 'Encounter/' . $listdata->ENCOUNTER_ID;
            $subject = 'Patient/' . ($listdata->IHS_ID ?? '');

            if (! is_string($subject) || ! preg_match('~^Patient/[A-Za-z0-9.-]{1,64}$~D', $subject)) {
                $result['status']          = 'Upstream Error';
                $result['message']         = 'IHS_ID pasien pada log Encounter kosong atau tidak valid.';
                $result['upstream_status'] = null;
                $batchResults[] = $result;
                continue;
            }

            $body['resourceType'] = 'Specimen';
            $body['identifier'] = [
                [
                    'system' => 'http://sys-ids.kemkes.go.id/specimen/' . $this->organizationId,
                    'value' => $identifier,
                    'assigner' => [
                        'reference' => 'Organization/' . $this->organizationId,
                    ],
                ],
            ];
            $body['status'] = 'available';
            $body['type'] = [
                'coding' => [
                    [
                        'system' => 'http://snomed.info/sct',
                        'code' => (string) $listdata->TYPE_CODE,
                    ],
                ],
            ];
            $body['collection'] = [
                'method' => [
                    'coding' => [
                        [
                            'system' => 'http://snomed.info/sct',
                            'code' => (string) $listdata->COLLECTION_CODE,
                        ],
                    ],
                ],
            ];
            $body['subject'] = [
                'reference' => $subject,
            ];
            $patientName = $listdata->NAME ?? null;
            if (is_string($patientName) && trim($patientName) !== '') {
                $body['subject']['display'] = $patientName;
            }
            $body['request'] = [
                [
                    'reference' => 'ServiceRequest/' . $listdata->SERVICE_REQUEST_ID,
                ],
            ];


            $response = $this->satusehatClient->post('Specimen', $body);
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
                [$lookup, $existing] = $this->resourceRecovery->findSpecimen($listdata->SERVICE_REQUEST_ID, $body);
                $lookupStatus = $lookup->getStatusCode();
                if ($lookupStatus === 429) {
                    $this->setRateLimitResult($lookup, $result);
                    $batchResults[] = $result;
                    break;
                }

                $result['upstream_status'] = $lookupStatus;
                if ($existing === null) {
                    $result['status']  = 'Check Failed';
                    $result['message'] = 'Specimen belum ditemukan secara unik dengan ServiceRequest, pasien, dan identifier yang sama. HTTP pencarian ' . $lookupStatus . '.';
                    $batchResults[] = $result;
                    continue;
                }

                $resource = $existing;
                $responsecode = $lookupStatus;
                $getUrl = $this->satusehatClient->getLastGetUrl($lookup);
            }

            if ($responsecode < 200 || $responsecode >= 300 || ($resource->resourceType ?? null) !== 'Specimen' || ! is_string($resource->id ?? null) || $resource->id === '') {
                $detail = implode(' | ', $messages);
                $result['status']  = 'Upstream Error';
                $result['message'] = 'Pengiriman Specimen gagal. HTTP ' . $responsecode . '.' . ($detail !== '' ? ' ' . substr($detail, 0, 150) : '');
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
            $result['message']         = $saved ? 'Specimen tersedia di SATUSEHAT dan log tersimpan.' : 'Specimen tersedia di SATUSEHAT, tetapi log gagal disimpan. Periksa sebelum mengirim ulang.';
            $result['upstream_status'] = $responsecode;
            $result['satusehat_id']    = $resource->id;
            $batchResults[] = $result;
        }

        return $this->response->setJSON([
            'results' => $batchResults,
        ]);
    }
}
