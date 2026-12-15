<?php

namespace App\Controllers\Restapi\Satusehat\Eoc;

use App\Controllers\BaseController;
use App\Libraries\SatusehatClient;
use App\Libraries\SatusehatResourceRecovery;
use App\Libraries\SatusehatSandboxFixtures;
use App\Models\Satusehat\EocModel;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Satusehat;

class PostEoc extends BaseController
{
    private EocModel $eocModel;
    private SatusehatClient $satusehatClient;
    private SatusehatResourceRecovery $resourceRecovery;
    private string $environment;
    private bool $isDevelopment;
    private string $organizationId;

    public function __construct()
    {
        $this->eocModel = new EocModel();
        $this->satusehatClient = new SatusehatClient();
        $this->resourceRecovery = new SatusehatResourceRecovery($this->satusehatClient);
        $this->environment = env('CI_ENVIRONMENT');
        $this->isDevelopment = $this->environment === 'development';
        $this->organizationId = (new Satusehat())->organizationId;
    }

    public function EocNeonate(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $resultmodels = $this->eocModel->episodeNeonate($this->environment);

        if ($resultmodels === []) {
            return $this->response->setJSON([
                'message' => 'Tidak ada EpisodeOfCare Neonate yang perlu diproses.',
                'results' => [],
            ]);
        }

        $batchResults = [];

        foreach ($resultmodels as $listdata) {
            $result     = [];
            $body       = [];
            $data       = [];
            $existing   = null;
            $identifier = (string) $listdata->NOMOR_KODE;

            $result['episode_id']      = $listdata->NOMOR_KODE;
            $result['resource_type']   = 'EpisodeOfCare';
            $result['satusehat_id']    = null;
            $result['upstream_status'] = null;

            $data['patient']['id'] = $listdata->IHS_ID;
            if (! preg_match('~^[A-Za-z0-9.-]{1,64}$~D', (string) $data['patient']['id']) || $identifier === '' || strtotime($listdata->PERIOD_START ?? '') === false) {
                $result['status'] = 'Check Failed';
                $result['message'] = 'IHS bayi, nomor kode, atau waktu mulai belum valid.';
                $batchResults[] = $result;
                continue;
            }

            $body['resourceType'] = 'EpisodeOfCare';
            $body['identifier'] = [
                [
                    'system' => 'http://sys-ids.kemkes.go.id/episode-of-care/' . $this->organizationId,
                    'value' => $identifier,
                ],
            ];
            $body['status'] = 'active';
            $body['type'] = [
                [
                    'coding' => [
                        [
                            'system' => 'http://terminology.kemkes.go.id/CodeSystem/episodeofcare-type',
                            'code' => 'Neonate',
                            'display' => 'Neonate',
                        ],
                    ],
                ],
            ];
            $body['patient'] = [
                'reference' => 'Patient/' . $data['patient']['id'],
            ];
            $body['managingOrganization'] = [
                'reference' => 'Organization/' . $this->organizationId,
            ];
            $body['period'] = [
                'start' => $listdata->PERIOD_START,
            ];
            $body['patient']['display'] = $listdata->NAMA_BAYI;
            $body['statusHistory'] = [
                [
                    'status' => 'active',
                    'period' => [
                        'start' => $listdata->PERIOD_START,
                    ],
                ],
            ];

            $response = $this->satusehatClient->post('EpisodeOfCare', $body);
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
            if (($resource->resourceType ?? null) === 'OperationOutcome') {
                foreach (is_array($issues) ? $issues : [] as $issue) {
                    $detail = trim(($issue->details->text ?? $issue->code ?? '') . ' ' . ($issue->diagnostics ?? ''));
                    if ($detail !== '') {
                        $messages[] = $detail;
                    }

                    if (($issue->code ?? null) === 'duplicate' || preg_match('/found duplicated EpisodeOfCare Type with status active\.\s*\(Rule Number: (10109|10110)\)/i', $detail)) {
                        $isDuplicate = true;
                    }
                }
            }

            if ($isDuplicate) {
                [$lookup, $existing] = $this->resourceRecovery->findEpisodeOfCare($body);
                $lookupStatus = $lookup->getStatusCode();
                if ($lookupStatus === 429) {
                    $this->setRateLimitResult($lookup, $result);
                    $batchResults[] = $result;
                    break;
                }

                $result['upstream_status'] = $lookupStatus;
                if ($existing === null) {
                    $result['status']  = 'Check Failed';
                    $result['message'] = 'EpisodeOfCare Neonate aktif belum ditemukan secara unik untuk pasien yang sama. HTTP pencarian ' . $lookupStatus . '.';
                    $batchResults[] = $result;
                    continue;
                }

                $resource = $existing;
                $responsecode = $lookupStatus;
            }

            if ($responsecode < 200 || $responsecode >= 300 || ($resource->resourceType ?? null) !== 'EpisodeOfCare' || ($resource->status ?? null) !== 'active' || ! is_string($resource->id ?? null) || ! preg_match('~^[A-Za-z0-9.-]{1,64}$~D', $resource->id)) {
                $result['status']  = 'Upstream Error';
                $result['message'] = 'Pengiriman EpisodeOfCare Neonate gagal. HTTP ' . $responsecode . '.' . ($messages === [] ? '' : ' ' . substr(implode(' | ', $messages), 0, 150));
                $batchResults[] = $result;
                continue;
            }

            $saved = $this->eocModel->saveEoc($listdata->PASIEN_ID, $resource, 'Neonate', $this->environment);
            $result['satusehat_id'] = $resource->id;
            $result['status'] = $saved ? 'Success' : 'Log Failed';
            if ($existing !== null) {
                $result['message'] = $saved ? 'EpisodeOfCare Neonate yang sudah ada di SATUSEHAT berhasil dicatat di log.' : 'EpisodeOfCare Neonate yang sudah ada ditemukan, tetapi log gagal disimpan.';
            } else {
                $result['message'] = $saved ? 'EpisodeOfCare Neonate berhasil dikirim dan log tersimpan.' : 'EpisodeOfCare Neonate sudah dibuat, tetapi log gagal disimpan. Periksa sebelum mengirim ulang.';
            }
            $batchResults[] = $result;
        }

        return $this->response->setJSON([
            'results' => $batchResults,
        ]);
    }
    public function EocANC(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $resultmodels = $this->eocModel->episodeAnc($this->environment);

        if ($resultmodels === []) {
            return $this->response->setJSON([
                'message' => 'Tidak ada EpisodeOfCare ANC yang perlu diproses.',
                'results' => [],
            ]);
        }

        $batchResults = [];

        foreach ($resultmodels as $listdata) {
            $result     = [];
            $body       = [];
            $data       = [];
            $existing   = null;
            $identifier = 'ANC-' . $listdata->EPISODE_ID;

            $result['episode_id']      = $listdata->EPISODE_ID;
            $result['resource_type']   = 'EpisodeOfCare';
            $result['satusehat_id']    = null;
            $result['upstream_status'] = null;

            if ($this->isDevelopment) {
                $data['patient']['id'] = SatusehatSandboxFixtures::getRandomPatient()['ihs'];
                $data['careManager']['id'] = SatusehatSandboxFixtures::getRandomPractitioner()['ihs'];
            } else {
                $data['patient']['id'] = $listdata->PATIENT_ID;
                $data['careManager']['id'] = $listdata->PRACTITIONER_ID;
            }

            $body['resourceType'] = 'EpisodeOfCare';
            $body['identifier'] = [
                [
                    'system' => 'http://sys-ids.kemkes.go.id/episode-of-care/' . $this->organizationId,
                    'value' => $identifier,
                ],
            ];
            $body['status'] = 'active';
            $body['type'] = [
                [
                    'coding' => [
                        [
                            'system' => 'http://terminology.kemkes.go.id/CodeSystem/episodeofcare-type',
                            'code' => 'ANC',
                            'display' => 'Antenatal Care',
                        ],
                    ],
                ],
            ];
            $body['patient'] = [
                'reference' => 'Patient/' . $data['patient']['id'],
            ];
            $body['managingOrganization'] = [
                'reference' => 'Organization/' . $this->organizationId,
            ];
            $body['period'] = [
                'start' => $listdata->PERIOD_START,
            ];
            $body['careManager'] = [
                'reference' => 'Practitioner/' . $data['careManager']['id'],
            ];

            $response = $this->satusehatClient->post('EpisodeOfCare', $body);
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
            if (($resource->resourceType ?? null) === 'OperationOutcome') {
                foreach (is_array($issues) ? $issues : [] as $issue) {
                    $detail = trim(($issue->details->text ?? $issue->code ?? '') . ' ' . ($issue->diagnostics ?? ''));
                    if ($detail !== '') {
                        $messages[] = $detail;
                    }

                    if (($issue->code ?? null) === 'duplicate' || preg_match('/found duplicated EpisodeOfCare Type with status active\.\s*\(Rule Number: (10109|10110)\)/i', $detail)) {
                        $isDuplicate = true;
                    }
                }
            }

            if ($isDuplicate) {
                [$lookup, $existing] = $this->resourceRecovery->findEpisodeOfCare($body);
                $lookupStatus = $lookup->getStatusCode();
                if ($lookupStatus === 429) {
                    $this->setRateLimitResult($lookup, $result);
                    $batchResults[] = $result;
                    break;
                }

                $result['upstream_status'] = $lookupStatus;
                if ($existing === null) {
                    $result['status']  = 'Check Failed';
                    $result['message'] = 'EpisodeOfCare ANC aktif belum ditemukan secara unik untuk pasien yang sama. HTTP pencarian ' . $lookupStatus . '.';
                    $batchResults[] = $result;
                    continue;
                }

                $resource = $existing;
                $responsecode = $lookupStatus;
            }

            if ($responsecode < 200 || $responsecode >= 300 || ($resource->resourceType ?? null) !== 'EpisodeOfCare' || ($resource->status ?? null) !== 'active' || ! is_string($resource->id ?? null) || ! preg_match('~^[A-Za-z0-9.-]{1,64}$~D', $resource->id)) {
                $result['status']  = 'Upstream Error';
                $result['message'] = 'Pengiriman EpisodeOfCare ANC gagal. HTTP ' . $responsecode . '.' . ($messages === [] ? '' : ' ' . substr(implode(' | ', $messages), 0, 150));
                $batchResults[] = $result;
                continue;
            }

            $saved = $this->eocModel->saveEoc($listdata->PASIEN_ID, $resource, 'ANC', $this->environment);
            $result['satusehat_id'] = $resource->id;
            $result['status'] = $saved ? 'Success' : 'Log Failed';
            if ($existing !== null) {
                $result['message'] = $saved ? 'EpisodeOfCare ANC yang sudah ada di SATUSEHAT berhasil dicatat di log.' : 'EpisodeOfCare ANC yang sudah ada ditemukan, tetapi log gagal disimpan.';
            } else {
                $result['message'] = $saved ? 'EpisodeOfCare ANC berhasil dikirim dan log tersimpan.' : 'EpisodeOfCare ANC sudah dibuat, tetapi log gagal disimpan. Periksa sebelum mengirim ulang.';
            }
            $batchResults[] = $result;
        }

        return $this->response->setJSON([
            'results' => $batchResults,
        ]);
    }
}
