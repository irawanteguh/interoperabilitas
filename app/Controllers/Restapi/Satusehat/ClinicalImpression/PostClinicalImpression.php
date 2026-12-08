<?php

namespace App\Controllers\Restapi\Satusehat\ClinicalImpression;

use App\Controllers\BaseController;
use App\Libraries\SatusehatClient;
use App\Libraries\SatusehatResourceRecovery;
use App\Models\Satusehat\ClinicalImpressionModel;
use App\Models\Satusehat\ResourceLogModel;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Satusehat;

class PostClinicalImpression extends BaseController
{
    private ClinicalImpressionModel $clinicalImpressionModel;
    private ResourceLogModel $resourceLogModel;
    private SatusehatClient $satusehatClient;
    private SatusehatResourceRecovery $resourceRecovery;
    private string $environment;
    private string $organizationId;

    public function __construct()
    {
        $this->clinicalImpressionModel = new ClinicalImpressionModel();
        $this->resourceLogModel = new ResourceLogModel();
        $this->satusehatClient = new SatusehatClient();
        $this->resourceRecovery = new SatusehatResourceRecovery($this->satusehatClient);
        $this->environment = env('CI_ENVIRONMENT');
        $this->organizationId = (new Satusehat())->organizationId;
    }

    public function ClinicalImpressionRJ(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $resultmodels = $this->clinicalImpressionModel->rawatjalan($this->environment);

        if ($resultmodels === []) {
            return $this->response->setJSON([
                'message' => 'Tidak ada ClinicalImpression rawat jalan yang perlu diproses.',
                'results' => [],
            ]);
        }

        $batchResults = [];

        foreach ($resultmodels as $listdata) {
            $result = [];
            $body = [];
            $identifier = 'Assessment_' . $listdata->EPISODE_ID;

            $result['episode_id']      = $listdata->EPISODE_ID;
            $result['resource_type']   = 'ClinicalImpression';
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
            $assessor = $encounter->participant[0]->individual->reference ?? '';

            if ($encounterStatus !== 200 || ($encounter->resourceType ?? null) !== 'Encounter' || ($encounter->id ?? null) !== $listdata->ENCOUNTER_ID || ! is_string($subject) || ! preg_match('~^Patient/[A-Za-z0-9.-]{1,64}$~D', $subject) || ! is_string($assessor) || ! preg_match('~^Practitioner/[A-Za-z0-9.-]{1,64}$~D', $assessor)) {
                $result['status']          = 'Upstream Error';
                $result['message']         = 'Referensi pasien atau praktisi pada Encounter tidak tersedia atau tidak cocok.';
                $result['upstream_status'] = $encounterStatus;
                $batchResults[] = $result;
                continue;
            }

            $body['resourceType'] = 'ClinicalImpression';
            $body['identifier'] = [
                [
                    'system' => 'http://sys-ids.kemkes.go.id/clinicalimpression/' . $this->organizationId,
                    'use' => 'official',
                    'value' => $identifier,
                ],
            ];
            $body['status'] = 'completed';
            $body['code'] = [
                'coding' => [
                    [
                        'system' => 'http://snomed.info/sct',
                        'code' => '312850006',
                        'display' => 'History of disorder',
                    ],
                ],
            ];
            $body['summary'] = $listdata->ASSESSMENT;
            $body['subject'] = [
                'reference' => $subject,
            ];
            $patientName = $encounter->subject->display ?? null;
            if (is_string($patientName) && trim($patientName) !== '') {
                $body['subject']['display'] = $patientName;
            }
            $body['encounter'] = [
                'reference' => $encounterReference,
            ];
            $body['assessor'] = [
                'reference' => $assessor,
            ];

            $problems = [];
            foreach (is_array($encounter->diagnosis ?? null) ? $encounter->diagnosis : [] as $diagnosis) {
                $condition = $diagnosis->condition->reference ?? null;
                if (is_string($condition) && preg_match('~^Condition/[A-Za-z0-9.-]{1,64}$~D', $condition)) {
                    $problems[$condition] = [
                        'reference' => $condition,
                    ];
                }
            }
            if ($problems !== []) {
                $body['problem'] = array_values($problems);
            }


            $response = $this->satusehatClient->post('ClinicalImpression', $body);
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
                [$lookup, $existing] = $this->resourceRecovery->findClinicalImpression($listdata->ENCOUNTER_ID, $body);
                $lookupStatus = $lookup->getStatusCode();
                if ($lookupStatus === 429) {
                    $this->setRateLimitResult($lookup, $result);
                    $batchResults[] = $result;
                    break;
                }

                $result['upstream_status'] = $lookupStatus;
                if ($existing === null) {
                    $result['status']  = 'Check Failed';
                    $result['message'] = 'ClinicalImpression belum ditemukan secara unik dengan Encounter, pasien, dan identifier yang sama. HTTP pencarian ' . $lookupStatus . '.';
                    $batchResults[] = $result;
                    continue;
                }

                $resource = $existing;
                $responsecode = $lookupStatus;
                $getUrl = $this->satusehatClient->getLastGetUrl($lookup);
            }

            if ($responsecode < 200 || $responsecode >= 300 || ($resource->resourceType ?? null) !== 'ClinicalImpression' || ! is_string($resource->id ?? null) || $resource->id === '') {
                $detail = implode(' | ', $messages);
                $result['status']  = 'Upstream Error';
                $result['message'] = 'Pengiriman ClinicalImpression gagal. HTTP ' . $responsecode . '.' . ($detail !== '' ? ' ' . substr($detail, 0, 150) : '');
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
            $result['message']         = $saved ? 'ClinicalImpression tersedia di SATUSEHAT dan log tersimpan.' : 'ClinicalImpression tersedia di SATUSEHAT, tetapi log gagal disimpan. Periksa sebelum mengirim ulang.';
            $result['upstream_status'] = $responsecode;
            $result['satusehat_id']    = $resource->id;
            $batchResults[] = $result;
        }

        return $this->response->setJSON([
            'results' => $batchResults,
        ]);
    }
}
