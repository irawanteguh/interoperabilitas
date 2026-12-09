<?php

namespace App\Controllers\Restapi\Satusehat\MedicationRequest;

use App\Controllers\BaseController;
use App\Libraries\SatusehatClient;
use App\Libraries\SatusehatResourceRecovery;
use App\Libraries\SatusehatSandboxFixtures;
use App\Models\Satusehat\MedicationRequestModel;
use App\Models\Satusehat\ResourceLogModel;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Satusehat;

class PostMedicationRequest extends BaseController
{
    private MedicationRequestModel $medicationRequestModel;
    private ResourceLogModel $resourceLogModel;
    private SatusehatClient $satusehatClient;
    private SatusehatResourceRecovery $resourceRecovery;
    private string $environment;
    private bool $isDevelopment;
    private string $organizationId;

    public function __construct()
    {
        $this->medicationRequestModel = new MedicationRequestModel();
        $this->resourceLogModel = new ResourceLogModel();
        $this->satusehatClient = new SatusehatClient();
        $this->resourceRecovery = new SatusehatResourceRecovery($this->satusehatClient);
        $this->environment = env('CI_ENVIRONMENT');
        $this->isDevelopment = $this->environment === 'development';
        $this->organizationId = (new Satusehat())->organizationId;
    }

    public function OrderNonaRacikan(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $resultmodels = $this->medicationRequestModel->ordernonracikan($this->environment);

        if ($resultmodels === []) {
            return $this->response->setJSON([
                'message' => 'Tidak ada MedicationRequest nonracikan yang perlu diproses.',
                'results' => [],
            ]);
        }

        $batchResults = [];

        foreach ($resultmodels as $listdata) {
            $result = [];
            $body = [];
            $data = [];
            $identifier = $listdata->EPISODE_ID . '-' . $listdata->TRANS_CO . '-' . $listdata->OBAT_ID . '-' . (string) ($listdata->ITEM_SEQUENCE ?? '');

            $result['episode_id']      = $listdata->EPISODE_ID;
            $result['resource_type']   = 'MedicationRequest';
            $result['satusehat_id']    = null;
            $result['upstream_status'] = null;

            if (filter_var($listdata->ITEM_SEQUENCE ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false) {
                $result['status'] = 'Invalid Data';
                $result['message'] = 'Sequence obat pada transaksi resep harus berupa bilangan bulat positif.';
                $batchResults[] = $result;
                continue;
            }

            if ($this->isDevelopment) {
                $data['requester']['id'] = SatusehatSandboxFixtures::getRandomPractitioner()['ihs'];
            } else {
                $data['requester']['id'] = $listdata->PRACTITIONER_ID;
                $data['requester']['name'] = $listdata->PRACTITIONER_NAME;
            }

            if (! is_string($data['requester']['id']) || ! preg_match('~^[A-Za-z0-9.-]{1,64}$~D', $data['requester']['id']) || ! is_string($listdata->MEDICATION_ID) || ! preg_match('~^[A-Za-z0-9.-]{1,64}$~D', $listdata->MEDICATION_ID) || empty($listdata->AUTHORED_ON)) {
                $result['status'] = 'Invalid Data';
                $result['message'] = 'ID Medication, IHS dokter pemesan, atau tanggal resep tidak valid.';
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

            $body['resourceType'] = 'MedicationRequest';
            $body['identifier'] = [
                [
                    'system' => 'http://sys-ids.kemkes.go.id/prescription/' . $this->organizationId,
                    'use' => 'official',
                    'value' => (string) $listdata->TRANS_CO,
                ],
                [
                    'system' => 'http://sys-ids.kemkes.go.id/prescription-item/' . $this->organizationId,
                    'use' => 'official',
                    'value' => $identifier,
                ],
            ];
            $body['status'] = 'active';
            $body['intent'] = 'order';
            // $body['category'] = [
            //     [
            //         'coding' => [
            //             [
            //                 'system' => 'http://terminology.hl7.org/CodeSystem/medicationrequest-category',
            //                 'code' => 'outpatient',
            //                 'display' => 'Outpatient',
            //             ],
            //         ],
            //     ],
            // ];
            $body['medicationReference'] = [
                'reference' => 'Medication/' . $listdata->MEDICATION_ID,
            ];
            $body['subject'] = [
                'reference' => $subject,
            ];
            $body['encounter'] = [
                'reference' => $encounterReference,
            ];
            $body['authoredOn'] = $listdata->AUTHORED_ON;
            $body['requester'] = [
                'reference' => 'Practitioner/' . $data['requester']['id'],
            ];
            if (! empty($data['requester']['name'])) {
                $body['requester']['display'] = $data['requester']['name'];
            }

            if (is_string($listdata->CATATAN ?? null) && trim($listdata->CATATAN) !== '') {
                $body['dosageInstruction'] = [
                    [
                        'sequence' => 1,
                        'text' => trim($listdata->CATATAN),
                    ],
                ];
            }

            $body['dispenseRequest'] = [
                'performer' => [
                    'reference' => 'Organization/' . $this->organizationId,
                ],
            ];


            $response = $this->satusehatClient->post('MedicationRequest', $body);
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
                [$lookup, $existing] = $this->resourceRecovery->findMedicationRequest($listdata->ENCOUNTER_ID, $body);
                $lookupStatus = $lookup->getStatusCode();
                if ($lookupStatus === 429) {
                    $this->setRateLimitResult($lookup, $result);
                    $batchResults[] = $result;
                    break;
                }

                $result['upstream_status'] = $lookupStatus;
                if ($existing === null) {
                    $result['status']  = 'Check Failed';
                    $result['message'] = 'MedicationRequest belum ditemukan secara unik dengan Encounter, pasien, dan identifier yang sama. HTTP pencarian ' . $lookupStatus . '.';
                    $batchResults[] = $result;
                    continue;
                }

                $resource = $existing;
                $responsecode = $lookupStatus;
                $getUrl = $this->satusehatClient->getLastGetUrl($lookup);
            }

            if ($responsecode < 200 || $responsecode >= 300 || ($resource->resourceType ?? null) !== 'MedicationRequest' || ! is_string($resource->id ?? null) || $resource->id === '') {
                $detail = implode(' | ', $messages);
                $result['status']  = 'Upstream Error';
                $result['message'] = 'Pengiriman MedicationRequest gagal. HTTP ' . $responsecode . '.' . ($detail !== '' ? ' ' . substr($detail, 0, 150) : '');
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
            $result['message']         = $saved ? 'MedicationRequest tersedia di SATUSEHAT dan log tersimpan.' : 'MedicationRequest tersedia di SATUSEHAT, tetapi log gagal disimpan. Periksa sebelum mengirim ulang.';
            $result['upstream_status'] = $responsecode;
            $result['satusehat_id']    = $resource->id;
            $batchResults[] = $result;
        }

        return $this->response->setJSON([
            'results' => $batchResults,
        ]);
    }
}
