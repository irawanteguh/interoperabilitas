<?php

namespace App\Controllers\Restapi\Satusehat\QuestionnaireResponse;

use App\Controllers\BaseController;
use App\Libraries\SatusehatClient;
use App\Libraries\SatusehatResourceRecovery;
use App\Libraries\SatusehatSandboxFixtures;
use App\Models\Satusehat\QuestionnaireResponseModel;
use App\Models\Satusehat\ResourceLogModel;
use CodeIgniter\HTTP\ResponseInterface;

class PostQuestionnaireResponse extends BaseController
{
    private QuestionnaireResponseModel $questionnaireResponseModel;
    private ResourceLogModel $resourceLogModel;
    private SatusehatClient $satusehatClient;
    private SatusehatResourceRecovery $resourceRecovery;
    private string $environment;
    private bool $isDevelopment;

    public function __construct()
    {
        $this->questionnaireResponseModel = new QuestionnaireResponseModel();
        $this->resourceLogModel = new ResourceLogModel();
        $this->satusehatClient = new SatusehatClient();
        $this->resourceRecovery = new SatusehatResourceRecovery($this->satusehatClient);
        $this->environment = env('CI_ENVIRONMENT');
        $this->isDevelopment = $this->environment === 'development';
    }

    public function QuestionnaireResponseMalnutrisiRJ(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $resultmodels = $this->questionnaireResponseModel->MalnutrisiRJ($this->environment);

        if ($resultmodels === []) {
            return $this->response->setJSON([
                'message' => 'Tidak ada QuestionnaireResponse rawat jalan yang perlu diproses.',
                'results' => [],
            ]);
        }

        $batchResults = [];

        foreach ($resultmodels as $listdata) {
            $result = [];
            $body = [];
            $data = [];

            $result['episode_id']      = $listdata->EPISODE_ID;
            $result['resource_type']   = 'QuestionnaireResponse';
            $result['satusehat_id']    = null;
            $result['upstream_status'] = null;

            if ($this->isDevelopment) {
                $data['author']['id'] = SatusehatSandboxFixtures::getRandomPractitioner()['ihs'];
            } else {
                $data['author']['id'] = $listdata->PRACTITIONER_ID;
            }

            if (empty($listdata->AUTHORED)) {
                $result['status'] = 'Invalid Data';
                $result['message'] = 'Waktu pencatatan asesmen untuk QuestionnaireResponse tidak tersedia.';
                $batchResults[] = $result;
                continue;
            }

            if (! is_string($data['author']['id']) || $data['author']['id'] === 'X' || ! preg_match('~^[A-Za-z0-9.-]{1,64}$~D', $data['author']['id'])) {
                $result['status'] = 'Invalid Data';
                $result['message'] = 'IHS ID praktisi pencatat QuestionnaireResponse tidak tersedia atau tidak valid.';
                $batchResults[] = $result;
                continue;
            }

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
                $result['message']         = 'Referensi pasien pada Encounter tidak tersedia atau tidak cocok.';
                $result['upstream_status'] = $encounterStatus;
                $batchResults[] = $result;
                continue;
            }

            $body['resourceType'] = 'QuestionnaireResponse';
            $body['questionnaire'] = 'https://fhir.kemkes.go.id/Questionnaire/Q0014';
            $body['status'] = 'completed';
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
            $body['authored'] = $listdata->AUTHORED;
            $body['author'] = [
                'reference' => 'Practitioner/' . $data['author']['id'],
            ];
            $body['source'] = [
                'reference' => $subject,
            ];
            $body['item'] = [
                [
                    'linkId' => '1',
                    'text' => 'Skrining Risiko Malnutrisi',
                    'item' => [
                        [
                            'linkId' => '1.1',
                            'text' => 'Apakah pasien memiliki status nutrisi kurang atau buruk secara klinis?',
                            'answer' => [
                                [
                                    'valueBoolean' => (string) $listdata->MASALAH_NUTRISI === '2',
                                ],
                            ],
                        ],
                    ],
                ],
            ];

            $response = $this->satusehatClient->post('QuestionnaireResponse', $body);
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
                [$lookup, $existing] = $this->resourceRecovery->findQuestionnaireResponse($listdata->ENCOUNTER_ID, $body);
                $lookupStatus = $lookup->getStatusCode();
                if ($lookupStatus === 429) {
                    $this->setRateLimitResult($lookup, $result);
                    $batchResults[] = $result;
                    break;
                }

                $result['upstream_status'] = $lookupStatus;
                if ($existing === null) {
                    $result['status']  = 'Check Failed';
                    $result['message'] = 'QuestionnaireResponse Q0014 belum ditemukan secara unik dengan Encounter, pasien, dan jawaban yang sama. HTTP pencarian ' . $lookupStatus . '.';
                    $batchResults[] = $result;
                    continue;
                }

                $resource = $existing;
                $responsecode = $lookupStatus;
                $getUrl = $this->satusehatClient->getLastGetUrl($lookup);
            }

            if ($responsecode < 200 || $responsecode >= 300 || ($resource->resourceType ?? null) !== 'QuestionnaireResponse' || ! is_string($resource->id ?? null) || $resource->id === '') {
                $detail = implode(' | ', $messages);
                $result['status']  = 'Upstream Error';
                $result['message'] = 'Pengiriman QuestionnaireResponse gagal. HTTP ' . $responsecode . '.' . ($detail !== '' ? ' ' . substr($detail, 0, 1000) : '');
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
            $result['message']         = $saved ? 'QuestionnaireResponse tersedia di SATUSEHAT dan log tersimpan.' : 'QuestionnaireResponse tersedia di SATUSEHAT, tetapi log gagal disimpan. Periksa sebelum mengirim ulang.';
            $result['upstream_status'] = $responsecode;
            $result['satusehat_id']    = $resource->id;
            $batchResults[] = $result;
        }

        return $this->response->setJSON([
            'results' => $batchResults,
        ]);
    }
}
