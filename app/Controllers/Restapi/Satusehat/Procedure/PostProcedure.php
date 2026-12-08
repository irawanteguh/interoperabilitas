<?php

namespace App\Controllers\Restapi\Satusehat\Procedure;

use App\Controllers\BaseController;
use App\Libraries\SatusehatClient;
use App\Libraries\SatusehatResourceRecovery;
use App\Libraries\SatusehatSandboxFixtures;
use App\Models\Satusehat\ProcedureModel;
use App\Models\Satusehat\ResourceLogModel;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Satusehat;

class PostProcedure extends BaseController
{
    private ProcedureModel $procedureModel;
    private ResourceLogModel $resourceLogModel;
    private SatusehatClient $satusehatClient;
    private SatusehatResourceRecovery $resourceRecovery;
    private string $environment;
    private bool $isDevelopment;
    private string $organizationId;

    public function __construct()
    {
        $this->procedureModel = new ProcedureModel();
        $this->resourceLogModel = new ResourceLogModel();
        $this->satusehatClient = new SatusehatClient();
        $this->resourceRecovery = new SatusehatResourceRecovery($this->satusehatClient);
        $this->environment = env('CI_ENVIRONMENT');
        $this->isDevelopment = $this->environment === 'development';
        $this->organizationId = (new Satusehat())->organizationId;
    }

    public function ProcedureRAD(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $resultmodels = $this->procedureModel->prosedurradiologi($this->environment);

        if ($resultmodels === []) {
            return $this->response->setJSON([
                'message' => 'Tidak ada pasien yang perlu diproses.',
                'results' => [],
            ]);
        }

        $batchResults = [];

        foreach ($resultmodels as $listdata) {
            $result     = [];
            $body       = [];
            $data       = [];
            $identifier = $listdata->TRANS_CO . '-' . $listdata->TEST_ID;

            $result['episode_id']      = $listdata->EPISODE_ID ?? null;
            $result['resource_type']   = 'Procedure';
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
                $data['performer']['id']      = $listdata->PRACTITIONERRADID;
                $data['performer']['name']    = $listdata->PRACTITIONERRADNAME;
            } else {
                $data['performer']['id']      = SatusehatSandboxFixtures::getRandomPractitioner()['ihs'];
                $data['performer']['name']    = $listdata->PRACTITIONERRADNAME;
            }

            $body['resourceType'] = 'Procedure';
            $body['identifier'] = [
                [
                    'system' => 'http://sys-ids.kemkes.go.id/procedure/' . $this->organizationId,
                    'value' => $identifier,
                ],
            ];
            $body['status'] = 'completed';
            $body['category'] = [
                'coding' => [
                    [
                        'system' => 'http://snomed.info/sct',
                        'code' => '103693007',
                        'display' => 'Diagnostic procedure',
                    ],
                ],
                'text' => 'Prosedur Diagnostik',
            ];
            $body['code'] = [
                'coding' => [
                    [
                        'system' => 'http://hl7.org/fhir/sid/icd-9-cm',
                        'code' => $listdata->ICD9CODE,
                        'display' => $listdata->ICD9DISPLAY,
                    ],
                ],
            ];
            $body['subject'] = [
                'reference' => $subject,
            ];
            $body['encounter'] = [
                'reference' => $encounterReference,
            ];
            $body['performedPeriod'] = [
                'start' => $listdata->PERFORMEDSTART,
                'end' => $listdata->PERFORMEDEND,
            ];
            $body['performer'] = [
                [
                    'actor' => [
                        // 'reference' => 'Practitioner/' . $data['performer']['id'],
                        'reference' => 'Practitioner/' . '10006926841',
                        'display' => $data['performer']['name'],
                    ],
                ],
            ];

            $response = $this->satusehatClient->post('Procedure', $body);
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
                [$lookup, $existing, $lookupDetail] = $this->resourceRecovery->findProcedure($listdata->ENCOUNTER_ID, $body);
                $lookupStatus = $lookup->getStatusCode();
                if ($lookupStatus === 429) {
                    $this->setRateLimitResult($lookup, $result);
                    $batchResults[] = $result;
                    break;
                }

                if ($existing === null) {
                    $result['status']  = 'Check Failed';
                    $result['message'] = 'Pencarian Procedure HTTP ' . $lookupStatus . '. ' . $lookupDetail;
                    $batchResults[] = $result;
                    continue;
                }

                $resource = $existing;
                $responsecode = $lookupStatus;
                $getUrl = $this->satusehatClient->getLastGetUrl($lookup);
            }

            if ($responsecode < 200 || $responsecode >= 300 || ($resource->resourceType ?? null) !== 'Procedure' || empty($resource->id)) {
                $detail = implode(' | ', $messages);
                $result['status']  = 'Upstream Error';
                $result['message'] = 'Pengiriman Procedure gagal. HTTP ' . $responsecode . '.' . ($detail !== '' ? ' ' . substr($detail, 0, 150) : '');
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
            $result['message']         = $saved ? 'Procedure berhasil dikirim dan log tersimpan.' : 'Procedure sudah dibuat, tetapi log gagal disimpan. Periksa sebelum mengirim ulang.';
            if ($isDuplicate) {
                $result['message'] = $saved ? 'Procedure yang sudah ada di SATUSEHAT berhasil dicatat di log.' : 'Procedure yang sudah ada ditemukan, tetapi log gagal disimpan.';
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
