<?php

namespace App\Controllers\Restapi\Satusehat\Immunization;

use App\Controllers\BaseController;
use App\Libraries\SatusehatClient;
use App\Libraries\SatusehatResourceRecovery;
use App\Libraries\SatusehatSandboxFixtures;
use App\Models\Satusehat\ImmunizationModel;
use App\Models\Satusehat\ResourceLogModel;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Satusehat;

class PostImmunization extends BaseController
{
    private ImmunizationModel $immunizationModel;
    private ResourceLogModel $resourceLogModel;
    private SatusehatClient $satusehatClient;
    private SatusehatResourceRecovery $resourceRecovery;
    private string $environment;
    private bool $isDevelopment;
    private string $organizationId;

    public function __construct()
    {
        $this->immunizationModel = new ImmunizationModel();
        $this->resourceLogModel = new ResourceLogModel();
        $this->satusehatClient = new SatusehatClient();
        $this->resourceRecovery = new SatusehatResourceRecovery($this->satusehatClient);
        $this->environment = env('CI_ENVIRONMENT');
        $this->isDevelopment = $this->environment === 'development';
        $this->organizationId = (new Satusehat())->organizationId;
    }

    public function ImmunizationRJ(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $resultmodels = $this->immunizationModel->vaksinpertama($this->environment);

        if ($resultmodels === []) {
            return $this->response->setJSON([
                'message' => 'Tidak ada riwayat imunisasi COVID-19 yang perlu diproses.',
                'results' => [],
            ]);
        }

        $batchResults = [];

        foreach ($resultmodels as $listdata) {
            $result = [];
            $body = [];
            $data = [];
            $identifier = 'COVID19-1-' . $listdata->PASIEN_ID;

            $result['episode_id']      = $listdata->EPISODE_ID;
            $result['resource_type']   = 'Immunization';
            $result['satusehat_id']    = null;
            $result['upstream_status'] = null;

            $data['practitioner']['id'] = $this->isDevelopment ? SatusehatSandboxFixtures::getRandomPractitioner()['ihs'] : ($listdata->PRACTITIONER_ID ?? '');
            $brand = $listdata->VAKSIN_PERTAMA === 'ASTRAZANECA' ? 'ASTRAZENECA' : $listdata->VAKSIN_PERTAMA;

            if (empty($listdata->RECORDED) || ! is_string($data['practitioner']['id']) || $data['practitioner']['id'] === 'X' || ! preg_match('~^[A-Za-z0-9.-]{1,64}$~D', $data['practitioner']['id'])) {
                $result['status'] = 'Invalid Data';
                $result['message'] = 'Waktu atau IHS ID petugas pencatat riwayat vaksinasi tidak tersedia.';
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

            $body['resourceType'] = 'Immunization';
            $body['identifier'] = [
                [
                    'system' => 'http://sys-ids.kemkes.go.id/immunization/' . $this->organizationId,
                    'use' => 'official',
                    'value' => $identifier,
                ],
            ];
            $body['status'] = 'completed';

            if ($brand === 'SINOVAC') {
                $body['vaccineCode'] = [
                    'coding' => [
                        [
                            'system' => 'http://sys-ids.kemkes.go.id/kfa',
                            'code' => 'VG213',
                            'display' => 'COVID-19',
                        ],
                        [
                            'system' => 'http://hl7.org/fhir/sid/cvx',
                            'code' => '511',
                            'display' => 'COVID-19 IV Non-US Vaccine (CoronaVac, Sinovac)',
                        ],
                    ],
                    'text' => $brand,
                ];
            } elseif ($brand === 'ASTRAZENECA') {
                $body['vaccineCode'] = [
                    'coding' => [
                        [
                            'system' => 'http://sys-ids.kemkes.go.id/kfa',
                            'code' => 'VG213',
                            'display' => 'COVID-19',
                        ],
                        [
                            'system' => 'http://hl7.org/fhir/sid/cvx',
                            'code' => '210',
                            'display' => 'COVID-19 vaccine, vector-nr, rS-ChAdOx1, PF, 0.5 mL',
                        ],
                    ],
                    'text' => $brand,
                ];
            } elseif ($brand === 'PFIZER') {
                $body['vaccineCode'] = [
                    'coding' => [
                        [
                            'system' => 'http://sys-ids.kemkes.go.id/kfa',
                            'code' => 'VG213',
                            'display' => 'COVID-19',
                        ],
                    ],
                    'text' => $brand,
                ];
            } else {
                $result['status'] = 'Invalid Data';
                $result['message'] = 'Merek vaksin tidak didukung.';
                $batchResults[] = $result;
                continue;
            }

            $body['patient'] = [
                'reference' => $subject,
            ];
            $body['encounter'] = [
                'reference' => $encounterReference,
            ];
            $body['occurrenceString'] = 'Tanggal vaksinasi tidak tercatat';
            $body['recorded'] = $listdata->RECORDED;
            $body['primarySource'] = false;
            $body['reasonCode'] = [
                [
                    'coding' => [
                        [
                            'system' => 'http://terminology.kemkes.go.id/CodeSystem/immunization-reason',
                            'code' => 'IM-Khusus',
                            'display' => 'Imunisasi Program Khusus',
                        ],
                    ],
                ],
            ];
            $body['reportOrigin'] = [
                'coding' => [
                    [
                        'system' => 'http://terminology.hl7.org/CodeSystem/immunization-origin',
                        'code' => 'recall',
                        'display' => 'Parent/Guardian/Patient Recall',
                    ],
                ],
            ];
            $body['protocolApplied'] = [
                [
                    'doseNumberPositiveInt' => 1,
                ],
            ];
            $body['performer'] = [
                [
                    'function' => [
                        'coding' => [
                            [
                                'system' => 'http://terminology.hl7.org/CodeSystem/v2-0443',
                                'code' => 'EP',
                            ],
                        ],
                    ],
                    'actor' => [
                        'reference' => 'Practitioner/' . $data['practitioner']['id'],
                    ],
                ],
                [
                    'function' => [
                        'coding' => [
                            [
                                'system' => 'http://terminology.hl7.org/CodeSystem/v2-0443',
                                'code' => 'EP',
                            ],
                        ],
                    ],
                    'actor' => [
                        'reference' => 'Organization/' . $this->organizationId,
                    ],
                ],
            ];


            $response = $this->satusehatClient->post('Immunization', $body);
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
                [$lookup, $existing] = $this->resourceRecovery->findImmunization($body);
                $lookupStatus = $lookup->getStatusCode();
                if ($lookupStatus === 429) {
                    $this->setRateLimitResult($lookup, $result);
                    $batchResults[] = $result;
                    break;
                }

                $result['upstream_status'] = $lookupStatus;
                if ($existing === null) {
                    $result['status']  = 'Check Failed';
                    $result['message'] = 'Immunization belum ditemukan secara unik dengan Encounter, pasien, dan identifier yang sama. HTTP pencarian ' . $lookupStatus . '.';
                    $batchResults[] = $result;
                    continue;
                }

                $resource = $existing;
                $responsecode = $lookupStatus;
                $getUrl = $this->satusehatClient->getLastGetUrl($lookup);
            }

            if ($responsecode < 200 || $responsecode >= 300 || ($resource->resourceType ?? null) !== 'Immunization' || ! is_string($resource->id ?? null) || $resource->id === '') {
                $detail = implode(' | ', $messages);
                $result['status']  = 'Upstream Error';
                $result['message'] = 'Pengiriman Immunization gagal. HTTP ' . $responsecode . '.' . ($detail !== '' ? ' ' . substr($detail, 0, 150) : '');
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
            $result['message']         = $saved ? 'Immunization tersedia di SATUSEHAT dan log tersimpan.' : 'Immunization tersedia di SATUSEHAT, tetapi log gagal disimpan. Periksa sebelum mengirim ulang.';
            $result['upstream_status'] = $responsecode;
            $result['satusehat_id']    = $resource->id;
            $batchResults[] = $result;
        }

        return $this->response->setJSON([
            'results' => $batchResults,
        ]);
    }
}
