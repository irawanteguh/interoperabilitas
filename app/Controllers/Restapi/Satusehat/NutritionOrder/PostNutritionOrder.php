<?php

namespace App\Controllers\Restapi\Satusehat\NutritionOrder;

use App\Controllers\BaseController;
use App\Libraries\SatusehatClient;
use App\Libraries\SatusehatResourceRecovery;
use App\Models\Satusehat\NutritionOrderModel;
use App\Models\Satusehat\ResourceLogModel;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Satusehat;

class PostNutritionOrder extends BaseController
{
    private NutritionOrderModel $nutritionOrderModel;
    private ResourceLogModel $resourceLogModel;
    private SatusehatClient $satusehatClient;
    private SatusehatResourceRecovery $resourceRecovery;
    private string $environment;
    private string $organizationId;

    public function __construct()
    {
        $this->nutritionOrderModel = new NutritionOrderModel();
        $this->resourceLogModel = new ResourceLogModel();
        $this->satusehatClient = new SatusehatClient();
        $this->resourceRecovery = new SatusehatResourceRecovery($this->satusehatClient);
        $this->environment = env('CI_ENVIRONMENT');
        $this->organizationId = (new Satusehat())->organizationId;
    }

    public function makanpagi_ri(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $resultmodels = $this->nutritionOrderModel->makanpagi_ri($this->environment);

        return $this->processBatch($resultmodels, 'MAKAN PAGI', '1');
    }

    public function snackpagi_ri(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $resultmodels = $this->nutritionOrderModel->snackpagi_ri($this->environment);

        return $this->processBatch($resultmodels, 'SNACK PAGI', '2');
    }

    public function makansiang_ri(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $resultmodels = $this->nutritionOrderModel->makansiang_ri($this->environment);

        return $this->processBatch($resultmodels, 'MAKAN SIANG', '3');
    }

    public function snacksore_ri(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $resultmodels = $this->nutritionOrderModel->snacksore_ri($this->environment);

        return $this->processBatch($resultmodels, 'SNACK SORE', '4');
    }

    public function makanmalam_ri(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $resultmodels = $this->nutritionOrderModel->makanmalam_ri($this->environment);

        return $this->processBatch($resultmodels, 'MAKAN MALAM', '5');
    }

    public function snackmalam_ri(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $resultmodels = $this->nutritionOrderModel->snackmalam_ri($this->environment);

        return $this->processBatch($resultmodels, 'SNACK MALAM', '6');
    }

    private function processBatch(array $resultmodels, string $mealLabel, string $jenis): ResponseInterface
    {

        if ($resultmodels === []) {
            return $this->response->setJSON([
                'message' => 'Tidak ada NutritionOrder rawat inap yang perlu diproses untuk ' . $mealLabel . '.',
                'results' => [],
            ]);
        }

        $batchResults = [];

        foreach ($resultmodels as $listdata) {
            $result = [];
            $body = [];
            $identifier = $listdata->ORDER_IDENTIFIER;

            $result['episode_id']      = $listdata->EPISODE_ID;
            $result['resource_type']   = 'NutritionOrder';
            $result['satusehat_id']    = null;
            $result['upstream_status'] = null;

            $encounterReference = 'Encounter/' . $listdata->ENCOUNTER_ID;
            $subject = 'Patient/' . ($listdata->IHS_ID ?? '');

            if (! is_string($subject) || ! preg_match('~^Patient/[A-Za-z0-9.-]{1,64}$~D', $subject)) {
                $result['status']          = 'Upstream Error';
                $result['message']         = 'IHS_ID pasien pada log Encounter kosong atau tidak valid.';
                $result['upstream_status'] = null;
                $batchResults[] = $result;
                continue;
            }

            $body['resourceType'] = 'NutritionOrder';
            $body['identifier'] = [
                [
                    'system' => 'http://sys-ids.kemkes.go.id/nutrition-order/' . $this->organizationId,
                    'value' => $identifier,
                ],
            ];
            $body['status'] = 'active';
            $body['intent'] = 'order';
            $body['patient'] = [
                'reference' => $subject,
            ];
            $body['encounter'] = [
                'reference' => $encounterReference,
            ];
            $body['dateTime'] = $listdata->ORDER_DATETIME;
            $body['oralDiet'] = [
                'instruction' => $mealLabel . ' : ' . $listdata->DIET_INSTRUCTION,
            ];

            $response = $this->satusehatClient->post('NutritionOrder', $body);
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
                [$lookup, $existing] = $this->resourceRecovery->findNutritionOrder($listdata->ENCOUNTER_ID, $body);
                $lookupStatus = $lookup->getStatusCode();
                if ($lookupStatus === 429) {
                    $this->setRateLimitResult($lookup, $result);
                    $batchResults[] = $result;
                    break;
                }

                $result['upstream_status'] = $lookupStatus;
                if ($existing === null) {
                    $result['status']  = 'Check Failed';
                    $result['message'] = 'NutritionOrder belum ditemukan secara unik dengan Encounter, pasien, dan identifier yang sama. HTTP pencarian ' . $lookupStatus . '.';
                    $batchResults[] = $result;
                    continue;
                }

                $resource = $existing;
                $responsecode = $lookupStatus;
                $getUrl = $this->satusehatClient->getLastGetUrl($lookup);
            }

            if ($responsecode < 200 || $responsecode >= 300 || ($resource->resourceType ?? null) !== 'NutritionOrder' || ! is_string($resource->id ?? null) || $resource->id === '') {
                $detail = implode(' | ', $messages);
                $result['status']  = 'Upstream Error';
                $result['message'] = 'Pengiriman NutritionOrder gagal. HTTP ' . $responsecode . '.' . ($detail !== '' ? ' ' . substr($detail, 0, 150) : '');
                $batchResults[] = $result;
                continue;
            }

            $saved = $this->resourceLogModel->saveResource(
                $listdata,
                $body,
                $resource,
                $responsecode,
                $this->environment,
                $jenis,
                $getUrl
            );

            $result['status']          = $saved ? 'Success' : 'Log Failed';
            $result['message']         = $saved ? 'NutritionOrder tersedia di SATUSEHAT dan log tersimpan.' : 'NutritionOrder tersedia di SATUSEHAT, tetapi log gagal disimpan. Periksa sebelum mengirim ulang.';
            $result['upstream_status'] = $responsecode;
            $result['satusehat_id']    = $resource->id;
            $batchResults[] = $result;
        }

        return $this->response->setJSON([
            'results' => $batchResults,
        ]);
    }
}
