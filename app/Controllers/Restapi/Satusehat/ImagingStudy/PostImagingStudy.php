<?php

namespace App\Controllers\Restapi\Satusehat\ImagingStudy;

use App\Controllers\BaseController;
use App\Libraries\SatusehatClient;
use App\Libraries\SatusehatResourceRecovery;
use App\Models\Satusehat\ImagingStudyModel;
use App\Models\Satusehat\ResourceLogModel;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Satusehat;

class PostImagingStudy extends BaseController
{
    private ImagingStudyModel $imagingStudyModel;
    private ResourceLogModel $resourceLogModel;
    private SatusehatClient $satusehatClient;
    private SatusehatResourceRecovery $resourceRecovery;
    private string $environment;
    private string $organizationId;

    public function __construct()
    {
        $this->imagingStudyModel = new ImagingStudyModel();
        $this->resourceLogModel = new ResourceLogModel();
        $this->satusehatClient = new SatusehatClient();
        $this->resourceRecovery = new SatusehatResourceRecovery($this->satusehatClient);
        $this->environment = env('CI_ENVIRONMENT');
        $this->organizationId = (new Satusehat())->organizationId;
    }

    public function ImagingStudyRAD(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $resultmodels = $this->imagingStudyModel->studiradiologi($this->environment);

        if ($resultmodels === []) {
            return $this->response->setJSON([
                'message' => 'Tidak ada ImagingStudy radiologi yang perlu diproses.',
                'results' => [],
            ]);
        }

        $batchResults = [];

        foreach ($resultmodels as $listdata) {
            $result     = [];
            $body       = [];
            $data       = [];

            $result['episode_id']      = $listdata->EPISODE_ID;
            $result['resource_type']   = 'ImagingStudy';
            $result['satusehat_id']    = null;
            $result['upstream_status'] = null;

            $subject = 'Patient/' . ($listdata->IHS_ID ?? '');

            if (! is_string($subject) || ! preg_match('~^Patient/[A-Za-z0-9.-]{1,64}$~D', $subject)) {
                $result['status']          = 'Upstream Error';
                $result['message']         = 'IHS_ID pasien pada log Encounter kosong atau tidak valid.';
                $result['upstream_status'] = null;
                $batchResults[] = $result;
                continue;
            }

            if (! preg_match('~^[A-Z][A-Z0-9]{0,15}$~D', (string) $listdata->MODALITY_CODE) || empty($listdata->ACCESSION_NUMBER) || empty($listdata->STARTED)) {
                $result['status'] = 'Invalid Data';
                $result['message'] = 'Modality, accession number, atau waktu mulai ImagingStudy tidak valid.';
                $batchResults[] = $result;
                continue;
            }

            $body['resourceType'] = 'ImagingStudy';
            $body['identifier'] = [
                [
                    'use' => 'usual',
                    'type' => [
                        'coding' => [
                            [
                                'system' => 'http://terminology.hl7.org/CodeSystem/v2-0203',
                                'code' => 'ACSN',
                            ],
                        ],
                    ],
                    'system' => 'http://sys-ids.kemkes.go.id/acsn/' . $this->organizationId,
                    'value' => (string) $listdata->ACCESSION_NUMBER,
                ],
            ];
            $body['status'] = 'available';
            $body['modality'] = [
                [
                    'system' => 'http://dicom.nema.org/resources/ontology/DCM',
                    'code' => $listdata->MODALITY_CODE,
                ],
            ];
            $body['subject'] = [
                'reference' => $subject,
                'display' => $listdata->NAME,
            ];
            $body['started'] = $listdata->STARTED;
            $body['basedOn'] = [
                [
                    'reference' => 'ServiceRequest/' . $listdata->SERVICE_REQUEST_ID,
                ],
            ];

            $response = $this->satusehatClient->post('ImagingStudy', $body);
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

                    if (($issue->code ?? null) === 'duplicate') {
                        $isDuplicate = true;
                    }
                }
            }

            if ($isDuplicate) {
                [$lookup, $existing] = $this->resourceRecovery->findImagingStudy($body);
                $lookupStatus = $lookup->getStatusCode();
                if ($lookupStatus === 429) {
                    $this->setRateLimitResult($lookup, $result);
                    $batchResults[] = $result;
                    break;
                }

                $result['upstream_status'] = $lookupStatus;
                if ($existing === null) {
                    $result['status']  = 'Check Failed';
                    $result['message'] = 'ImagingStudy belum ditemukan secara unik dengan ServiceRequest, pasien, dan identifier yang sama. HTTP pencarian ' . $lookupStatus . '.';
                    $batchResults[] = $result;
                    continue;
                }

                $resource = $existing;
                $responsecode = $lookupStatus;
                $getUrl = $this->satusehatClient->getLastGetUrl($lookup);
            }

            if ($responsecode < 200 || $responsecode >= 300 || ($resource->resourceType ?? null) !== 'ImagingStudy' || empty($resource->id)) {
                $detail = implode(' | ', $messages);
                $result['status']  = 'Upstream Error';
                $result['message'] = 'Pengiriman ImagingStudy gagal. HTTP ' . $responsecode . '.' . ($detail !== '' ? ' ' . substr($detail, 0, 150) : '');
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
            $result['message']         = $saved ? 'ImagingStudy berhasil dikirim dan log tersimpan.' : 'ImagingStudy sudah dibuat, tetapi log gagal disimpan. Periksa sebelum mengirim ulang.';
            if ($isDuplicate) {
                $result['message'] = $saved ? 'ImagingStudy yang sudah ada di SATUSEHAT berhasil dicatat di log.' : 'ImagingStudy yang sudah ada ditemukan, tetapi log gagal disimpan.';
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
