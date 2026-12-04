<?php

namespace App\Controllers\Restapi\Satusehat\Encounter;

use App\Controllers\BaseController;
use App\Libraries\SatusehatClient;
use App\Libraries\Uuid;
use App\Libraries\SatusehatResourceRecovery;
use App\Libraries\SatusehatSandboxFixtures;
use App\Models\Satusehat\EncounterModel;
use App\Models\Satusehat\IcdExcludeModel;
use App\Models\Satusehat\ResourceLogModel;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Satusehat;

class PostEncounter extends BaseController
{
    private EncounterModel $EncounterModel;
    private IcdExcludeModel $icdExcludeModel;
    private ResourceLogModel $resourceLogModel;
    private bool $isDevelopment;
    private SatusehatClient $satusehatClient;

    public function __construct()
    {
        $this->EncounterModel = new EncounterModel();
        $this->icdExcludeModel = new IcdExcludeModel();
        $this->resourceLogModel = new ResourceLogModel();
        $this->isDevelopment = env('CI_ENVIRONMENT') === 'development';
        $this->satusehatClient = new SatusehatClient();
    }

    public function EncounterRJ(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');

        $resultmodels = $this->EncounterModel->kunjunganrawatjalan(env('CI_ENVIRONMENT'));

        if ($resultmodels === []) {
            return $this->response->setJSON([
                'message' => 'Tidak ada pasien yang perlu diproses.',
                'results' => [],
            ]);
        }

        $organizationId = (new Satusehat())->organizationId;
        $batchResults = [];

        foreach ($resultmodels as $patient) {
            $result = [];
            $body   = [];
            $data   = [];
            $uuidencounter = Uuid::v4();
            

            if (! $this->isDevelopment) {
                $data['patient']['id']        = $patient->PATIENTID;
                $data['patient']['mr']        = $patient->PATIENTMR;
                $data['patient']['name']      = $patient->PATIENTNAME;
                $data['practitioner']['id']   = $patient->PRACTITIONERID;
                $data['practitioner']['name'] = $patient->PRACTITIONERNAME;
                $data['location']['id']       = $patient->LOCATIONID;
                $data['location']['name']     = $patient->LOCATIONNAME;
            } else {
                $data['patient']['id']        = SatusehatSandboxFixtures::getRandomPatient()['ihs'];
                $data['patient']['mr']        = '123456';
                $data['patient']['name']      = $patient->PATIENTNAME;
                $data['practitioner']['id']   = SatusehatSandboxFixtures::getRandomPractitioner()['ihs'];
                $data['practitioner']['name'] = $patient->PRACTITIONERNAME;
                $data['location']['id']       = '91b6b664-929e-4b67-802a-a0a86a607a0c';
                $data['location']['name']     = $patient->LOCATIONNAME;
            }

            // $result['status']          = 'Ready';
            // $result['message']         = 'Data kunjungan siap diproses.';
            // $result['upstream_status'] = null;
            // $result['episode_id']      = $patient->EPISODE_ID ?? null;
            // $result['resource_type']   = 'Encounter';
            // $result['satusehat_id']    = null;

            $body['resourceType']        = 'Bundle';
            $body['type']                = 'transaction';
            $body['entry'][0]['fullUrl'] = 'urn:uuid:' . $uuidencounter;
            $body['entry'][0]['request'] = [
                'method' => 'POST',
                'url'    => 'Encounter',
            ];
            $body['entry'][0]['resource'] = [
                'resourceType' => 'Encounter',
                'status' => 'finished',
                'class' => [
                    'system'  => 'http://terminology.hl7.org/CodeSystem/v3-ActCode',
                    'code'    => 'AMB',
                    'display' => 'ambulatory',
                ],
                'identifier' => [
                    [
                        'system' => 'http://sys-ids.kemkes.go.id/encounter/' . $organizationId,
                        'use'    => 'official',
                        'value'  => $patient->EPISODE_ID,
                    ],
                ],
                'subject' => [
                    'reference' => 'Patient/' . $data['patient']['id'],
                    'display'   => $data['patient']['name'],
                ],
                'serviceProvider' => [
                    'reference' => 'Organization/' . $organizationId,
                ],
                'period' => [
                    'start' => $patient->PERIODSTART,
                    'end'   => $patient->FINISH,
                ],
                'participant' => [
                    [
                        'individual' => [
                            'reference' => 'Practitioner/' . $data['practitioner']['id'],
                            'display'   => $data['practitioner']['name'],
                        ],
                        'type' => [
                            [
                                'coding' => [
                                    [
                                        'system'  => 'http://terminology.hl7.org/CodeSystem/v3-ParticipationType',
                                        'code'    => 'ATND',
                                        'display' => 'attender',
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
                'location' => [
                    [
                        'location' => [
                            'reference' => 'Location/' . $data['location']['id'],
                            'display'   => $data['location']['name'],
                        ],
                        'period' => [
                            'start' => $patient->PERIODSTART,
                            'end'   => $patient->FINISH,
                        ],
                        'extension' => [
                            [
                                'url' => 'https://fhir.kemkes.go.id/r4/StructureDefinition/ServiceClass',
                                'extension' => [
                                    [
                                        'url' => 'value',
                                        'valueCodeableConcept' => [
                                            'coding' => [
                                                [
                                                    'system'  => 'http://terminology.kemkes.go.id/CodeSystem/locationServiceClass-Outpatient',
                                                    'code'    => 'reguler',
                                                    'display' => 'Kelas Reguler',
                                                ],
                                            ],
                                        ],
                                    ],
                                    [
                                        'url' => 'upgradeClassIndicator',
                                        'valueCodeableConcept' => [
                                            'coding' => [
                                                [
                                                    'system'  => 'http://terminology.kemkes.go.id/CodeSystem/locationUpgradeClass',
                                                    'code'    => 'kelas-tetap',
                                                    'display' => 'Kelas Tetap Perawatan',
                                                ],
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ];

            foreach ([
                'PLANNED'     => 'planned',
                'PERIODSTART' => 'arrived',
                'TRIAGE'      => 'triaged',
                'FINISH'      => 'finished',
            ] as $field => $status) {
                if (!empty($patient->$field) && $patient->$field !== 'T+00:00') {
                    $body['entry'][0]['resource']['statusHistory'][] = [
                        'status' => $status,
                        'period' => [
                            'start' => $patient->{$field},
                            'end'   => $patient->{$field},
                        ],
                    ];
                }
            }

            if (!empty($patient->INPROGRESSSTART) && !empty($patient->INPROGRESSEND)
                && $patient->INPROGRESSSTART !== 'T+00:00' && $patient->INPROGRESSEND !== 'T+00:00') {
                $body['entry'][0]['resource']['statusHistory'][] = [
                    'status' => 'in-progress',
                    'period' => [
                        'start' => $patient->INPROGRESSSTART,
                        'end'   => strtotime($patient->INPROGRESSEND) < strtotime($patient->INPROGRESSSTART) ? $patient->INPROGRESSSTART : $patient->INPROGRESSEND,
                    ],
                ];
            }

            foreach (explode('|', (string) ($patient->CONDITION ?? '')) as $condition) {
                $parts   = explode(';', $condition, 2);
                $code    = trim($parts[0]);
                $display = trim($parts[1] ?? '');

                if ($code === '' || $display === '') {
                    continue;
                }

                $uuidcondition = Uuid::v4();
                $body['entry'][0]['resource']['diagnosis'][] = [
                    'condition' => [
                        'reference' => 'urn:uuid:' . $uuidcondition,
                        'display' => $display,
                    ],
                    'rank' => count($body['entry']),
                    'use' => [
                        'coding' => [
                            [
                                'system' => 'http://terminology.hl7.org/CodeSystem/diagnosis-role',
                                'code' => 'DD',
                                'display' => 'Discharge diagnosis',
                            ],
                        ],
                    ],
                ];
                $body['entry'][] = [
                    'fullUrl' => 'urn:uuid:' . $uuidcondition,
                    'request' => [
                        'method' => 'POST',
                        'url'    => 'Condition',
                    ],
                    'resource' => [
                        'resourceType' => 'Condition',
                        'identifier' => [
                            [
                                'system' => 'http://sys-ids.kemkes.go.id/condition/' . $organizationId,
                                'use' => 'official',
                                'value' => $patient->EPISODE_ID,
                            ],
                        ],
                        'category' => [
                            [
                                'coding' => [
                                    [
                                        'system' => 'http://terminology.hl7.org/CodeSystem/condition-category',
                                        'code' => 'encounter-diagnosis',
                                        'display' => 'Encounter Diagnosis',
                                    ],
                                ],
                            ],
                        ],
                        'clinicalStatus' => [
                            'coding' => [
                                [
                                    'system' => 'http://terminology.hl7.org/CodeSystem/condition-clinical',
                                    'code' => 'active',
                                    'display' => 'Active',
                                ],
                            ],
                        ],
                        'code' => [
                            'coding' => [
                                [
                                    'system' => 'http://hl7.org/fhir/sid/icd-10',
                                    'code' => $code,
                                    'display' => $display,
                                ],
                            ],
                        ],
                        'encounter' => [
                            'reference' => 'urn:uuid:' . $uuidencounter,
                        ],
                        'subject' => [
                            'reference' => 'Patient/' . $data['patient']['id'],
                            'display'   => $data['patient']['name'],
                        ],
                        'recorder' => [
                            'reference' => 'Practitioner/' . $data['practitioner']['id'],
                            'display'   => $data['practitioner']['name'],
                        ],
                    ],
                ];

                if (!empty($patient->INPROGRESSEND) && $patient->INPROGRESSEND !== 'T+00:00') {
                    $body['entry'][count($body['entry']) - 1]['resource']['onsetDateTime'] = $patient->INPROGRESSEND;
                    $body['entry'][count($body['entry']) - 1]['resource']['recordedDate']  = $patient->INPROGRESSEND;
                }
            }

            $response     = $this->satusehatClient->postBundle($body);
            $responsecode = $response->getStatusCode();
            if ($responsecode === 429) {
                $this->setRateLimitResult($response, $result);
                $result['episode_id'] = $patient->EPISODE_ID ?? null;
                $result['resource_type'] = 'Encounter';
                $result['satusehat_id'] = null;
                $batchResults[] = $result;
                break;
            }

            $response     = json_decode($response->getBody());
            $entries      = $response->entry ?? [];

            if (env('DEBUG', false) === true) {
                return $this->response->setJSON($response);
            }

            $result['upstream_status'] = $responsecode;

            $hasError = false;
            $issues   = $response->issue ?? [];
            $messages = [];

            foreach (is_array($issues) ? $issues : [] as $issue) {
                $hasError    = $hasError || in_array($issue->severity ?? '', ['error', 'fatal'], true);
                $text        = $issue->details->text ?? $issue->code ?? '';
                $diagnostics = $issue->diagnostics ?? '';
                $messages[]  = $text . ' ' . $diagnostics;

                if (($response->resourceType ?? null) === 'OperationOutcome' && in_array($issue->severity ?? '', ['error', 'fatal'], true) && preg_match("~Code not found: '([A-Za-z0-9.-]{1,10})' in system: http://hl7\\.org/fhir/sid/icd-10(?:\\s|$)~", $text, $matches)) {
                    $savedCode = $this->icdExcludeModel->saveCode($matches[1], $patient->LOKASI_ID ?? '001');

                    if (!$savedCode) {
                        $messages[] = 'Kode ICD gagal disimpan ke daftar pengecualian.';
                    }

                }

                if (($issue->code ?? null) === 'duplicate') {
                    $recovery = new SatusehatResourceRecovery($this->satusehatClient);
                    $result = [];

                    $result['status']          = 'Check Failed';
                    $result['message']         = 'Encounter belum ditemukan secara unik. Periksa sebelum mengirim ulang.';
                    $result['upstream_status'] = null;
                    $result['episode_id']      = $patient->EPISODE_ID;
                    $result['resource_type']   = 'Encounter';
                    $result['satusehat_id']    = null;
            
                    $encounter  = $recovery->findEncounter($patient->EPISODE_ID);
                    $conditions = $recovery->findConditions($patient->EPISODE_ID);

                    if ($encounter === null) {
                        $batchResults[] = $result;
                        continue 2;
                    }
                    if ($conditions === null || ($conditions === [] && !empty($encounter->diagnosis))) {
                        $result['message'] = 'Encounter ditemukan, tetapi pencarian Condition belum lengkap. Log belum disimpan.';
                        $result['resource_type'] = 'Condition';
                        $result['satusehat_id'] = $encounter->id;

                        $batchResults[] = $result;
                        continue 2;
                    }
            
                    $resources = array_merge([$encounter], $conditions);
                    $payload   = ['entry' => []];
                    $entries   = [];

                    foreach ($resources as $resource) {
                        $payload['entry'][] = ['resource' => [
                            'resourceType' => $resource->resourceType,
                            'identifier' => array_map(static fn($identifier) => (array) $identifier, $resource->identifier ?? []),
                        ]];
                        $entries[] = (object) ['response' => (object) [
                            'resourceType' => $resource->resourceType,
                            'resourceID' => $resource->id,
                            'status' => '200 OK',
                            'lastModified' => $resource->meta->lastUpdated ?? null,
                            'etag' => isset($resource->meta->versionId) ? 'W/"' . $resource->meta->versionId . '"' : null,
                        ]];
                    }

                    $saved = $this->resourceLogModel->saveBundle($patient, $payload, $entries, env('CI_ENVIRONMENT'), '1');
            
                    foreach ($resources as $resource) {
                        $result = [];
                        
                        $result['status'] = $saved ? 'Success' : 'Log Failed';
                        $result['message'] = $saved ? 'Resource sudah ada. Log lokal berhasil dipulihkan.' : 'Log gagal disimpan. Periksa sebelum mengirim ulang.';
                        $result['upstream_status'] = 200;
                        $result['episode_id'] = $patient->EPISODE_ID;
                        $result['resource_type'] = $resource->resourceType;
                        $result['satusehat_id'] = $resource->id;
                        $batchResults[] = $result;
                    }
            
                    continue 2;
                }
            }

            if ($responsecode < 200 || $responsecode >= 300 || $hasError) {
                $result['status']        = 'Upstream Error';
                $result['message']       = substr(implode(' ', $messages), 0, 100);
                $result['episode_id']    = $patient->EPISODE_ID ?? null;
                $result['resource_type'] = 'Encounter';

                $batchResults[] = $result;
                continue;
            }

            if (($response->type ?? null) !== 'transaction-response' || !is_array($entries) || $entries === []) {
                $result['status']        = 'Invalid Response';
                $result['message']       = 'Respons Bundle tidak berisi hasil transaksi.';
                $result['episode_id']    = $patient->EPISODE_ID ?? null;
                $result['resource_type'] = 'Encounter';

                $batchResults[] = $result;
                continue;
            }

            $this->resourceLogModel->saveBundle($patient, $body, $entries, env('CI_ENVIRONMENT'), '1');

            foreach ($entries as $entry) {
                $result           = [];
                $resourceResponse = $entry->response ?? null;
                $resourceStatus   = (int) ($resourceResponse->status ?? 0);

                $result['status']          = $resourceStatus;
                $result['message']         = $resourceResponse->status ?? 'Status resource tidak tersedia.';
                $result['upstream_status'] = $resourceStatus ?: $responsecode;
                $result['episode_id']      = $patient->EPISODE_ID ?? null;
                $result['resource_type']   = $resourceResponse->resourceType ?? null;
                $result['satusehat_id']    = $resourceResponse->resourceID ?? null;

                $batchResults[] = $result;
            }
        }
        

        return $this->response->setJSON(['results' => $batchResults,]);
    }

    public function EncounterIGD(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');

        $resultmodels = $this->EncounterModel->kunjunganigd(env('CI_ENVIRONMENT'));

        if ($resultmodels === []) {
            return $this->response->setJSON([
                'message' => 'Tidak ada pasien yang perlu diproses.',
                'results' => [],
            ]);
        }

        $organizationId = (new Satusehat())->organizationId;
        $batchResults = [];

        foreach ($resultmodels as $patient) {
            $result = [];
            $body   = [];
            $data   = [];
            $uuidencounter = Uuid::v4();
            

            if (! $this->isDevelopment) {
                $data['patient']['id']        = $patient->PATIENTID;
                $data['patient']['mr']        = $patient->PATIENTMR;
                $data['patient']['name']      = $patient->PATIENTNAME;
                $data['practitioner']['id']   = $patient->PRACTITIONERID;
                $data['practitioner']['name'] = $patient->PRACTITIONERNAME;
                $data['location']['id']       = $patient->LOCATIONID;
                $data['location']['name']     = $patient->LOCATIONNAME;
            } else {
                $data['patient']['id']        = SatusehatSandboxFixtures::getRandomPatient()['ihs'];
                $data['patient']['mr']        = '123456';
                $data['patient']['name']      = $patient->PATIENTNAME;
                $data['practitioner']['id']   = SatusehatSandboxFixtures::getRandomPractitioner()['ihs'];
                $data['practitioner']['name'] = $patient->PRACTITIONERNAME;
                $data['location']['id']       = '91b6b664-929e-4b67-802a-a0a86a607a0c';
                $data['location']['name']     = $patient->LOCATIONNAME;
            }

            // $result['status']          = 'Ready';
            // $result['message']         = 'Data kunjungan siap diproses.';
            // $result['upstream_status'] = null;
            // $result['episode_id']      = $patient->EPISODE_ID ?? null;
            // $result['resource_type']   = 'Encounter';
            // $result['satusehat_id']    = null;

            $body['resourceType']        = 'Bundle';
            $body['type']                = 'transaction';
            $body['entry'][0]['fullUrl'] = 'urn:uuid:' . $uuidencounter;
            $body['entry'][0]['request'] = [
                'method' => 'POST',
                'url'    => 'Encounter',
            ];
            $body['entry'][0]['resource'] = [
                'resourceType' => 'Encounter',
                'status' => 'finished',
                'class' => [
                    'system'  => 'http://terminology.hl7.org/CodeSystem/v3-ActCode',
                    'code'    => 'EMER',
                    'display' => 'emergency',
                ],
                'identifier' => [
                    [
                        'system' => 'http://sys-ids.kemkes.go.id/encounter/' . $organizationId,
                        'use'    => 'official',
                        'value'  => $patient->EPISODE_ID,
                    ],
                ],
                'subject' => [
                    'reference' => 'Patient/' . $data['patient']['id'],
                    'display'   => $data['patient']['name'],
                ],
                'serviceProvider' => [
                    'reference' => 'Organization/' . $organizationId,
                ],
                'period' => [
                    'start' => $patient->PERIODSTART,
                    'end'   => $patient->FINISH,
                ],
                'participant' => [
                    [
                        'individual' => [
                            'reference' => 'Practitioner/' . $data['practitioner']['id'],
                            'display'   => $data['practitioner']['name'],
                        ],
                        'type' => [
                            [
                                'coding' => [
                                    [
                                        'system'  => 'http://terminology.hl7.org/CodeSystem/v3-ParticipationType',
                                        'code'    => 'ATND',
                                        'display' => 'attender',
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
                'location' => [
                    [
                        'location' => [
                            'reference' => 'Location/' . $data['location']['id'],
                            'display'   => $data['location']['name'],
                        ],
                        'period' => [
                            'start' => $patient->PERIODSTART,
                            'end'   => $patient->FINISH,
                        ],
                        'extension' => [
                            [
                                'url' => 'https://fhir.kemkes.go.id/r4/StructureDefinition/ServiceClass',
                                'extension' => [
                                    [
                                        'url' => 'value',
                                        'valueCodeableConcept' => [
                                            'coding' => [
                                                [
                                                    'system'  => 'http://terminology.kemkes.go.id/CodeSystem/locationServiceClass-Outpatient',
                                                    'code'    => 'reguler',
                                                    'display' => 'Kelas Reguler',
                                                ],
                                            ],
                                        ],
                                    ],
                                    [
                                        'url' => 'upgradeClassIndicator',
                                        'valueCodeableConcept' => [
                                            'coding' => [
                                                [
                                                    'system'  => 'http://terminology.kemkes.go.id/CodeSystem/locationUpgradeClass',
                                                    'code'    => 'kelas-tetap',
                                                    'display' => 'Kelas Tetap Perawatan',
                                                ],
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ];

            foreach ([
                'PERIODSTART' => 'arrived',
                'FINISH'      => 'finished',
            ] as $field => $status) {
                if (!empty($patient->$field) && $patient->$field !== 'T+00:00') {
                    $body['entry'][0]['resource']['statusHistory'][] = [
                        'status' => $status,
                        'period' => [
                            'start' => $patient->{$field},
                            'end'   => $patient->{$field},
                        ],
                    ];
                }
            }

            // if (!empty($patient->INPROGRESSSTART) && !empty($patient->INPROGRESSEND)
            //     && $patient->INPROGRESSSTART !== 'T+00:00' && $patient->INPROGRESSEND !== 'T+00:00') {
            //     $body['entry'][0]['resource']['statusHistory'][] = [
            //         'status' => 'in-progress',
            //         'period' => [
            //             'start' => $patient->INPROGRESSSTART,
            //             'end'   => strtotime($patient->INPROGRESSEND) < strtotime($patient->INPROGRESSSTART) ? $patient->INPROGRESSSTART : $patient->INPROGRESSEND,
            //         ],
            //     ];
            // }

            foreach (explode('|', (string) ($patient->CONDITION ?? '')) as $condition) {
                $parts   = explode(';', $condition, 2);
                $code    = trim($parts[0]);
                $display = trim($parts[1] ?? '');

                if ($code === '' || $display === '') {
                    continue;
                }

                $uuidcondition = Uuid::v4();
                $body['entry'][0]['resource']['diagnosis'][] = [
                    'condition' => [
                        'reference' => 'urn:uuid:' . $uuidcondition,
                        'display' => $display,
                    ],
                    'rank' => count($body['entry']),
                    'use' => [
                        'coding' => [
                            [
                                'system' => 'http://terminology.hl7.org/CodeSystem/diagnosis-role',
                                'code' => 'DD',
                                'display' => 'Discharge diagnosis',
                            ],
                        ],
                    ],
                ];
                $body['entry'][] = [
                    'fullUrl' => 'urn:uuid:' . $uuidcondition,
                    'request' => [
                        'method' => 'POST',
                        'url'    => 'Condition',
                    ],
                    'resource' => [
                        'resourceType' => 'Condition',
                        'identifier' => [
                            [
                                'system' => 'http://sys-ids.kemkes.go.id/condition/' . $organizationId,
                                'use' => 'official',
                                'value' => $patient->EPISODE_ID,
                            ],
                        ],
                        'category' => [
                            [
                                'coding' => [
                                    [
                                        'system' => 'http://terminology.hl7.org/CodeSystem/condition-category',
                                        'code' => 'encounter-diagnosis',
                                        'display' => 'Encounter Diagnosis',
                                    ],
                                ],
                            ],
                        ],
                        'clinicalStatus' => [
                            'coding' => [
                                [
                                    'system' => 'http://terminology.hl7.org/CodeSystem/condition-clinical',
                                    'code' => 'active',
                                    'display' => 'Active',
                                ],
                            ],
                        ],
                        'code' => [
                            'coding' => [
                                [
                                    'system' => 'http://hl7.org/fhir/sid/icd-10',
                                    'code' => $code,
                                    'display' => $display,
                                ],
                            ],
                        ],
                        'encounter' => [
                            'reference' => 'urn:uuid:' . $uuidencounter,
                        ],
                        'subject' => [
                            'reference' => 'Patient/' . $data['patient']['id'],
                            'display'   => $data['patient']['name'],
                        ],
                        'recorder' => [
                            'reference' => 'Practitioner/' . $data['practitioner']['id'],
                            'display'   => $data['practitioner']['name'],
                        ],
                    ],
                ];

                // if (!empty($patient->INPROGRESSEND) && $patient->INPROGRESSEND !== 'T+00:00') {
                //     $body['entry'][count($body['entry']) - 1]['resource']['onsetDateTime'] = $patient->INPROGRESSEND;
                //     $body['entry'][count($body['entry']) - 1]['resource']['recordedDate']  = $patient->INPROGRESSEND;
                // }
            }

            $response     = $this->satusehatClient->postBundle($body);
            $responsecode = $response->getStatusCode();
            if ($responsecode === 429) {
                $this->setRateLimitResult($response, $result);
                $result['episode_id'] = $patient->EPISODE_ID ?? null;
                $result['resource_type'] = 'Encounter';
                $result['satusehat_id'] = null;
                $batchResults[] = $result;
                break;
            }

            $response     = json_decode($response->getBody());
            $entries      = $response->entry ?? [];

            if (env('DEBUG', false) === true) {
                return $this->response->setJSON($response);
            }

            $result['upstream_status'] = $responsecode;

            $hasError = false;
            $issues   = $response->issue ?? [];
            $messages = [];

            foreach (is_array($issues) ? $issues : [] as $issue) {
                $hasError    = $hasError || in_array($issue->severity ?? '', ['error', 'fatal'], true);
                $text        = $issue->details->text ?? $issue->code ?? '';
                $diagnostics = $issue->diagnostics ?? '';
                $messages[]  = $text . ' ' . $diagnostics;

                if (($response->resourceType ?? null) === 'OperationOutcome' && in_array($issue->severity ?? '', ['error', 'fatal'], true) && preg_match("~Code not found: '([A-Za-z0-9.-]{1,10})' in system: http://hl7\\.org/fhir/sid/icd-10(?:\\s|$)~", $text, $matches)) {
                    $savedCode = $this->icdExcludeModel->saveCode($matches[1], $patient->LOKASI_ID ?? '001');

                    if (!$savedCode) {
                        $messages[] = 'Kode ICD gagal disimpan ke daftar pengecualian.';
                    }
                    
                }

                if (($issue->code ?? null) === 'duplicate') {
                    $recovery = new SatusehatResourceRecovery($this->satusehatClient);
                    $result = [];

                    $result['status']          = 'Check Failed';
                    $result['message']         = 'Encounter belum ditemukan secara unik. Periksa sebelum mengirim ulang.';
                    $result['upstream_status'] = null;
                    $result['episode_id']      = $patient->EPISODE_ID;
                    $result['resource_type']   = 'Encounter';
                    $result['satusehat_id']    = null;
            
                    $encounter  = $recovery->findEncounter($patient->EPISODE_ID);
                    $conditions = $recovery->findConditions($patient->EPISODE_ID);

                    if ($encounter === null) {
                        $batchResults[] = $result;
                        continue 2;
                    }
                    if ($conditions === null || ($conditions === [] && !empty($encounter->diagnosis))) {
                        $result['message'] = 'Encounter ditemukan, tetapi pencarian Condition belum lengkap. Log belum disimpan.';
                        $result['resource_type'] = 'Condition';
                        $result['satusehat_id'] = $encounter->id;

                        $batchResults[] = $result;
                        continue 2;
                    }
            
                    $resources = array_merge([$encounter], $conditions);
                    $payload   = ['entry' => []];
                    $entries   = [];

                    foreach ($resources as $resource) {
                        $payload['entry'][] = ['resource' => [
                            'resourceType' => $resource->resourceType,
                            'identifier' => array_map(static fn($identifier) => (array) $identifier, $resource->identifier ?? []),
                        ]];
                        $entries[] = (object) ['response' => (object) [
                            'resourceType' => $resource->resourceType,
                            'resourceID' => $resource->id,
                            'status' => '200 OK',
                            'lastModified' => $resource->meta->lastUpdated ?? null,
                            'etag' => isset($resource->meta->versionId) ? 'W/"' . $resource->meta->versionId . '"' : null,
                        ]];
                    }

                    $saved = $this->resourceLogModel->saveBundle($patient, $payload, $entries, env('CI_ENVIRONMENT'), '2');
            

                    foreach ($resources as $resource) {
                        $result = [];
                        
                        $result['status'] = $saved ? 'Success' : 'Log Failed';
                        $result['message'] = $saved ? 'Resource sudah ada. Log lokal berhasil dipulihkan.' : 'Log gagal disimpan. Periksa sebelum mengirim ulang.';
                        $result['upstream_status'] = 200;
                        $result['episode_id'] = $patient->EPISODE_ID;
                        $result['resource_type'] = $resource->resourceType;
                        $result['satusehat_id'] = $resource->id;
                        $batchResults[] = $result;
                    }
            
                    continue 2;
                }
            }

            if ($responsecode < 200 || $responsecode >= 300 || $hasError) {
                $result['status']        = 'Upstream Error';
                $result['message']       = substr(implode(' ', $messages), 0, 100);
                $result['episode_id']    = $patient->EPISODE_ID ?? null;
                $result['resource_type'] = 'Encounter';

                $batchResults[] = $result;
                continue;
            }

            if (($response->type ?? null) !== 'transaction-response' || !is_array($entries) || $entries === []) {
                $result['status']        = 'Invalid Response';
                $result['message']       = 'Respons Bundle tidak berisi hasil transaksi.';
                $result['episode_id']    = $patient->EPISODE_ID ?? null;
                $result['resource_type'] = 'Encounter';

                $batchResults[] = $result;
                continue;
            }

            $this->resourceLogModel->saveBundle($patient, $body, $entries, env('CI_ENVIRONMENT'), '2');

            foreach ($entries as $entry) {
                $result           = [];
                $resourceResponse = $entry->response ?? null;
                $resourceStatus   = (int) ($resourceResponse->status ?? 0);

                $result['status']          = $resourceStatus;
                $result['message']         = $resourceResponse->status ?? 'Status resource tidak tersedia.';
                $result['upstream_status'] = $resourceStatus ?: $responsecode;
                $result['episode_id']      = $patient->EPISODE_ID ?? null;
                $result['resource_type']   = $resourceResponse->resourceType ?? null;
                $result['satusehat_id']    = $resourceResponse->resourceID ?? null;

                $batchResults[] = $result;
            }
        }
        

        return $this->response->setJSON(['results' => $batchResults,]);
    }
}










