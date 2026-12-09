<?php

namespace App\Controllers\Restapi\Satusehat\MedicationDispense;

use App\Controllers\BaseController;
use App\Libraries\SatusehatClient;
use App\Libraries\SatusehatResourceRecovery;
use App\Models\Satusehat\MedicationDispenseModel;
use App\Models\Satusehat\ResourceLogModel;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Satusehat;

class PostMedicationDispense extends BaseController
{
    private MedicationDispenseModel $medicationDispenseModel;
    private ResourceLogModel $resourceLogModel;
    private SatusehatClient $satusehatClient;
    private SatusehatResourceRecovery $resourceRecovery;
    private string $environment;
    private string $organizationId;

    public function __construct()
    {
        $this->medicationDispenseModel = new MedicationDispenseModel();
        $this->resourceLogModel = new ResourceLogModel();
        $this->satusehatClient = new SatusehatClient();
        $this->resourceRecovery = new SatusehatResourceRecovery($this->satusehatClient);
        $this->environment = env('CI_ENVIRONMENT');
        $this->organizationId = (new Satusehat())->organizationId;
    }

    public function OrderNonaRacikan(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $resultmodels = $this->medicationDispenseModel->dispensenonracikan($this->environment);

        if ($resultmodels === []) {
            return $this->response->setJSON([
                'message' => 'Tidak ada MedicationDispense nonracikan yang perlu diproses.',
                'results' => [],
            ]);
        }

        $batchResults = [];

        foreach ($resultmodels as $listdata) {
            $result = [];
            $body = [];
            $identifier = $listdata->TRANS_VALID_ID . '-' . $listdata->OBAT_ID . '-' . (string) ($listdata->ITEM_SEQUENCE ?? '');

            $result['episode_id']      = $listdata->EPISODE_ID;
            $result['resource_type']   = 'MedicationDispense';
            $result['satusehat_id']    = null;
            $result['upstream_status'] = null;

            if (filter_var($listdata->ITEM_SEQUENCE ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false) {
                $result['status'] = 'Invalid Data';
                $result['message'] = 'Sequence obat farmasi harus berupa bilangan bulat positif.';
                $batchResults[] = $result;
                continue;
            }

            if (! is_string($listdata->MEDICATION_ID) || ! preg_match('~^[A-Za-z0-9][A-Za-z0-9.-]{0,63}$~D', $listdata->MEDICATION_ID) || ! is_string($listdata->MEDICATION_REQUEST_ID) || ! preg_match('~^[A-Za-z0-9][A-Za-z0-9.-]{0,63}$~D', $listdata->MEDICATION_REQUEST_ID) || ! is_numeric($listdata->QUANTITY) || (float) $listdata->QUANTITY <= 0) {
                $result['status'] = 'Invalid Data';
                $result['message'] = 'ID Medication, ID MedicationRequest, atau jumlah obat farmasi tidak valid.';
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

            $medicationReference = 'Medication/' . $listdata->MEDICATION_ID;
            $medicationResponse = $this->satusehatClient->get($medicationReference);
            $medicationStatus = $medicationResponse->getStatusCode();
            if ($medicationStatus === 429) {
                $this->setRateLimitResult($medicationResponse, $result);
                $batchResults[] = $result;
                break;
            }

            $medication = json_decode($medicationResponse->getBody());
            if ($medicationStatus !== 200 || ($medication->resourceType ?? null) !== 'Medication' || ($medication->id ?? null) !== $listdata->MEDICATION_ID) {
                $result['status'] = 'Upstream Error';
                $result['message'] = 'Medication yang dirujuk tidak tersedia atau tidak cocok. HTTP ' . $medicationStatus . '.';
                $result['upstream_status'] = $medicationStatus;
                $batchResults[] = $result;
                continue;
            }

            $product = null;
            $codings = $medication->code->coding ?? [];
            foreach (is_array($codings) ? $codings : [] as $coding) {
                if (($coding->system ?? null) === 'http://sys-ids.kemkes.go.id/kfa' && ($coding->code ?? null) === (string) $listdata->KFA_ID) {
                    $product = $coding;
                    break;
                }
            }

            if ($product === null) {
                $result['status'] = 'Invalid Data';
                $result['message'] = 'Kode KFA Medication tidak sesuai dengan Produk Obat Aktual satuan Tablet pada master POA.';
                $result['upstream_status'] = $medicationStatus;
                $batchResults[] = $result;
                continue;
            }

            $body['resourceType'] = 'MedicationDispense';
            $body['identifier'] = [
                [
                    'system' => 'http://sys-ids.kemkes.go.id/prescription/' . $this->organizationId,
                    'use' => 'official',
                    'value' => (string) $listdata->TRANS_VALID_ID,
                ],
                [
                    'system' => 'http://sys-ids.kemkes.go.id/prescription-item/' . $this->organizationId,
                    'use' => 'official',
                    'value' => $identifier,
                ],
            ];
            $body['status'] = 'completed';
            $body['medicationReference'] = [
                'reference' => $medicationReference,
            ];
            if (is_string($product->display ?? null) && trim($product->display) !== '') {
                $body['medicationReference']['display'] = $product->display;
            }
            $body['subject'] = [
                'reference' => $subject,
            ];
            $body['context'] = [
                'reference' => $encounterReference,
            ];
            $body['performer'] = [
                [
                    'actor' => [
                        'reference' => 'Organization/' . $this->organizationId,
                    ],
                ],
            ];
            $body['authorizingPrescription'] = [
                [
                    'reference' => 'MedicationRequest/' . $listdata->MEDICATION_REQUEST_ID,
                ],
            ];
            $body['quantity'] = [
                'value' => (float) $listdata->QUANTITY,
                'unit' => 'TAB',
                'system' => 'http://terminology.hl7.org/CodeSystem/v3-orderableDrugForm',
                'code' => 'TAB',
            ];

            $response = $this->satusehatClient->post('MedicationDispense', $body);
            $responsecode = $response->getStatusCode();
            $resource = json_decode($response->getBody());

            if ($responsecode === 429) {
                $this->setRateLimitResult($response, $result);
                $batchResults[] = $result;
                break;
            }

            $result['upstream_status'] = $responsecode;

            if (env('DEBUG', false) === true) {
                return $this->response->setJSON($response);
            }

            $issues = $resource->issue ?? [];
            $isDuplicate = false;
            $getUrl = null;
            $messages = [];
            if (($resource->resourceType ?? null) === 'OperationOutcome') {
                foreach (is_array($issues) ? $issues : [] as $issue) {
                    $expressions = $issue->expression ?? [];
                    $field = is_array($expressions) ? implode(', ', $expressions) : '';
                    $detail = trim(($issue->details->text ?? $issue->code ?? '') . ' ' . ($issue->diagnostics ?? ''));
                    if ($field !== '') {
                        $detail .= ' [' . $field . ']';
                    }
                    if ($detail !== '') {
                        $messages[] = $detail;
                    }
                    if (($issue->code ?? null) === 'duplicate') {
                        $isDuplicate = true;
                    }
                }
            }

            if ($isDuplicate) {
                [$lookup, $existing] = $this->resourceRecovery->findMedicationDispense($listdata->MEDICATION_REQUEST_ID, $body);
                $lookupStatus = $lookup->getStatusCode();
                if ($lookupStatus === 429) {
                    $this->setRateLimitResult($lookup, $result);
                    $batchResults[] = $result;
                    break;
                }

                $result['upstream_status'] = $lookupStatus;
                if ($existing === null) {
                    $result['status']  = 'Check Failed';
                    $result['message'] = 'MedicationDispense belum ditemukan secara unik dengan MedicationRequest, pasien, dan identifier item yang sama. HTTP pencarian ' . $lookupStatus . '.';
                    $batchResults[] = $result;
                    continue;
                }

                $resource = $existing;
                $responsecode = $lookupStatus;
                $getUrl = $this->satusehatClient->getLastGetUrl($lookup);
            }

            if ($responsecode < 200 || $responsecode >= 300 || ($resource->resourceType ?? null) !== 'MedicationDispense' || ! is_string($resource->id ?? null) || $resource->id === '') {
                $detail = implode(' | ', $messages);
                $result['status']  = 'Upstream Error';
                $result['message'] = 'Pengiriman MedicationDispense gagal. HTTP ' . $responsecode . '.' . ($detail !== '' ? ' ' . substr($detail, 0, 1000) : '');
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
            $result['message']         = $saved ? 'MedicationDispense tersedia di SATUSEHAT dan log tersimpan.' : 'MedicationDispense tersedia di SATUSEHAT, tetapi log gagal disimpan. Periksa sebelum mengirim ulang.';
            $result['upstream_status'] = $responsecode;
            $result['satusehat_id']    = $resource->id;
            $batchResults[] = $result;
        }

        return $this->response->setJSON([
            'results' => $batchResults,
        ]);
    }
}
