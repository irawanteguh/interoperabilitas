<?php

namespace App\Controllers\Restapi\Satusehat\Composition;

use App\Controllers\BaseController;
use App\Libraries\SatusehatClient;
use App\Libraries\SatusehatResourceRecovery;
use App\Models\Satusehat\CompositionModel;
use App\Models\Satusehat\ResourceLogModel;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Satusehat;

class PostComposition extends BaseController
{
    private CompositionModel $compositionModel;
    private ResourceLogModel $resourceLogModel;
    private SatusehatClient $satusehatClient;
    private SatusehatResourceRecovery $resourceRecovery;
    private string $environment;
    private string $organizationId;

    public function __construct()
    {
        $this->compositionModel = new CompositionModel();
        $this->resourceLogModel = new ResourceLogModel();
        $this->satusehatClient = new SatusehatClient();
        $this->resourceRecovery = new SatusehatResourceRecovery($this->satusehatClient);
        $this->environment = env('CI_ENVIRONMENT');
        $this->organizationId = (new Satusehat())->organizationId;
    }

    public function CompositionResumeRJ(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        set_time_limit(180);
        $resultmodels = $this->compositionModel->resumemedisrawatjalan($this->environment);

        if ($resultmodels === []) {
            return $this->response->setJSON([
                'message' => 'Tidak ada Composition rawat jalan yang perlu diproses.',
                'results' => [],
            ]);
        }

        $batchResults = [];

        foreach ($resultmodels as $listdata) {
            $result     = [];
            // Reset the PHP budget for GET, POST, duplicate recovery, and log persistence.
            set_time_limit(180);
            $body       = [];
            $data       = [];
            $identifier = $listdata->EPISODE_ID;

            $result['episode_id']      = $listdata->EPISODE_ID;
            $result['resource_type']   = 'Composition';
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

            $encounter    = json_decode($encounterResponse->getBody());
            $subject      = $encounter->subject->reference ?? '';
            $author       = $encounter->participant[0]->individual->reference ?? '';
            $periodEnd    = $encounter->period->end ?? null;
            $endTimestamp = is_string($periodEnd) ? strtotime($periodEnd) : false;

            if ($encounterStatus !== 200 || ($encounter->resourceType ?? null) !== 'Encounter' || ($encounter->id ?? null) !== $listdata->ENCOUNTER_ID || ($encounter->status ?? null) !== 'finished' || ! is_string($subject) || ! preg_match('~^Patient/[A-Za-z0-9.-]{1,64}$~D', $subject) || ! is_string($author) || ! preg_match('~^Practitioner/[A-Za-z0-9.-]{1,64}$~D', $author) || $endTimestamp === false) {
                $result['status']          = 'Upstream Error';
                $result['message']         = 'Data Encounter rawat jalan belum lengkap atau belum selesai. HTTP ' . $encounterStatus . '.';
                $result['upstream_status'] = $encounterStatus;
                $batchResults[] = $result;
                continue;
            }

            $data['patient']['reference'] = $subject;
            $data['author']['reference']  = $author;
            $endDate = new \DateTimeImmutable('@' . $endTimestamp);

            $body['resourceType'] = 'Composition';
            $body['identifier'] = [
                'system' => 'http://sys-ids.kemkes.go.id/composition/' . $this->organizationId,
                'use' => 'official',
                'value' => $identifier,
            ];
            $body['status'] = 'final';
            $body['category'] = [
                [
                    'coding' => [
                        [
                            'system' => 'http://loinc.org',
                            'code' => 'LP173421-1',
                            'display' => 'Report',
                        ],
                    ],
                ],
            ];
            $body['type'] = [
                'coding' => [
                    [
                        'system' => 'http://loinc.org',
                        'code' => '88645-7',
                        'display' => 'Outpatient hospital Discharge summary',
                    ],
                ],
            ];
            $body['subject'] = [
                'reference' => $data['patient']['reference'],
            ];
            $body['date'] = $endDate->format(DATE_ATOM);
            $body['title'] = 'Resume Medis Rawat Jalan ' . $endDate->setTimezone(new \DateTimeZone('Asia/Jakarta'))->format('Y-m-d');
            $body['author'] = [
                [
                    'reference' => $data['author']['reference'],
                ],
            ];
            $body['custodian'] = [
                'reference' => 'Organization/' . $this->organizationId,
            ];
            $body['encounter'] = [
                'reference' => $encounterReference,
            ];

            $response = $this->satusehatClient->post('Composition', $body);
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

                    if (($issue->code ?? null) === 'duplicate' || ($responsecode === 400 && strpos($detail, 'RuleNumber: 20002') !== false)) {
                        $isDuplicate = true;
                    }
                }
            }

            if ($isDuplicate) {
                [$lookup, $existing] = $this->resourceRecovery->findComposition($listdata->ENCOUNTER_ID, $body);
                $lookupStatus = $lookup->getStatusCode();
                if ($lookupStatus === 429) {
                    $this->setRateLimitResult($lookup, $result);
                    $batchResults[] = $result;
                    break;
                }

                if ($existing === null) {
                    $result['status']  = 'Check Failed';
                    $result['message'] = 'Composition belum ditemukan secara unik. HTTP pencarian ' . $lookupStatus . '. Periksa sebelum mengirim ulang.';
                    $batchResults[] = $result;
                    continue;
                }

                $resource = $existing;
                $responsecode = $lookupStatus;
                $getUrl = $this->satusehatClient->getLastGetUrl($lookup);
            }

            if ($responsecode < 200 || $responsecode >= 300 || ($resource->resourceType ?? null) !== 'Composition' || empty($resource->id)) {
                $detail = implode(' | ', $messages);
                $result['status']  = 'Upstream Error';
                $result['message'] = 'Pengiriman Composition gagal. HTTP ' . $responsecode . '.' . ($detail !== '' ? ' ' . $detail : '');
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
            $result['message']         = $saved ? 'Composition berhasil dikirim dan log tersimpan.' : 'Composition sudah dibuat, tetapi log gagal disimpan. Periksa sebelum mengirim ulang.';
            if ($isDuplicate) {
                $result['message'] = $saved ? 'Composition yang sudah ada di SATUSEHAT berhasil dicatat di log.' : 'Composition yang sudah ada ditemukan, tetapi log gagal disimpan.';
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
