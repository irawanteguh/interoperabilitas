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
    private EncounterModel $encounterModel;
    private IcdExcludeModel $icdExcludeModel;
    private ResourceLogModel $resourceLogModel;
    private SatusehatClient $satusehatClient;
    private SatusehatResourceRecovery $resourceRecovery;
    private string $environment;
    private bool $isDevelopment;
    private string $organizationId;

    public function __construct()
    {
        $this->encounterModel = new EncounterModel();
        $this->icdExcludeModel = new IcdExcludeModel();
        $this->resourceLogModel = new ResourceLogModel();
        $this->satusehatClient = new SatusehatClient();
        $this->resourceRecovery = new SatusehatResourceRecovery($this->satusehatClient);
        $this->environment = env('CI_ENVIRONMENT');
        $this->isDevelopment = $this->environment === 'development';
        $this->organizationId = (new Satusehat())->organizationId;
    }

    public function EncounterINC(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $resultmodels = $this->encounterModel->kunjunganinc($this->environment);
        if ($resultmodels === []) {
            return $this->response->setJSON([
                'message' => 'Tidak ada Encounter INC bayi yang perlu diproses.',
                'results' => [],
            ]);
        }

        $batchResults = [];
        $processed = [];
        foreach ($resultmodels as $listdata) {
            if (isset($processed[$listdata->EPISODE_ID])) {
                continue;
            }
            $processed[$listdata->EPISODE_ID] = true;
            $result = [];
            $body = [];
            $data = [];
            $result['episode_id'] = $listdata->EPISODE_ID;
            $result['resource_type'] = 'Encounter';
            $result['satusehat_id'] = null;
            $result['upstream_status'] = null;

            if (! $this->isDevelopment) {
                $data['patient']['id']        = $listdata->PATIENTID;
                $data['patient']['name']      = $listdata->PATIENTNAME;
                $data['practitioner']['id']   = $listdata->PRACTITIONERID;
                $data['practitioner']['name'] = $listdata->PRACTITIONERNAME;
                $data['location']['id']       = $listdata->LOCATIONID;
                $data['location']['name']     = $listdata->LOCATIONNAME;
            } else {
                $data['patient']['id']        = $listdata->PATIENTID;
                $data['patient']['name']      = $listdata->PATIENTNAME;
                $data['practitioner']['id']   = SatusehatSandboxFixtures::getRandomPractitioner()['ihs'];
                $data['practitioner']['name'] = $listdata->PRACTITIONERNAME;
                $data['location']['id']       = '91b6b664-929e-4b67-802a-a0a86a607a0c';
                $data['location']['name']     = $listdata->LOCATIONNAME;
            }

            if (strtotime($listdata->PERIODSTART ?? '') === false || empty($data['location']['id'])) {
                $result['status'] = 'Check Failed';
                $result['message'] = 'Waktu masuk atau lokasi INC bayi belum valid.';
                $batchResults[] = $result;
                continue;
            }

            $body['resourceType'] = 'Encounter';
            $body['identifier'] = [
                [
                    'system' => 'http://sys-ids.kemkes.go.id/encounter/' . $this->organizationId,
                    'value' => $listdata->EPISODE_ID,
                ],
            ];
            if (! empty($listdata->EOCID)) {
                // $body['episodeOfCare'] = [
                //     [
                //         'reference' => 'EpisodeOfCare/' . $listdata->EOCID,
                //     ],
                // ];
            }
            $body['status'] = 'arrived';
            $body['class'] = [
                'system'  => 'http: //terminology.hl7.org/CodeSystem/v3-ActCode',
                'code'    => 'IMP',
                'display' => 'inpatient encounter',
            ];
            $body['serviceType'] = [
                'coding' => [
                    [
                        'system' => 'http://snomed.info/sct',
                        'code' => '840586005',
                        'display' => 'Neonatal service',
                    ],
                ],
            ];
            $body['subject'] = [
                'reference' => 'Patient/' . $data['patient']['id'],
                'display' => $data['patient']['name'],
            ];
            $body['participant'] = [
                [
                    'type' => [
                        [
                            'coding' => [
                                [
                                    'system' => 'http://terminology.hl7.org/CodeSystem/v3-ParticipationType',
                                    'code' => 'ATND',
                                    'display' => 'attender',
                                ],
                            ],
                        ],
                    ],
                    'individual' => [
                        'reference' => 'Practitioner/' . $data['practitioner']['id'],
                        'display' => $data['practitioner']['name'],
                    ],
                ],
            ];
            $body['period'] = [
                'start' => $listdata->PERIODSTART,
            ];
            $body['location'] = [
                [
                    'location' => [
                        'reference' => 'Location/' . $data['location']['id'],
                        'display' => $data['location']['name'],
                    ],
                ],
            ];
            $body['location'][0]['extension'] = [
                [
                    'url' => 'https://fhir.kemkes.go.id/r4/StructureDefinition/ServiceClass',
                    'extension' => [
                        [
                            'url' => 'value',
                            'valueCodeableConcept' => [
                                'coding' => [
                                    [
                                        'system' => 'http://terminology.kemkes.go.id/CodeSystem/locationServiceClass-Outpatient',
                                        'code' => 'reguler',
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
                                        'system' => 'http://terminology.kemkes.go.id/CodeSystem/locationUpgradeClass',
                                        'code' => 'kelas-tetap',
                                        'display' => 'Kelas Tetap Perawatan',
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ];
            $body['statusHistory'] = [
                [
                    'status' => 'arrived',
                    'period' => [
                        'start' => $listdata->PERIODSTART,
                    ],
                ],
            ];
            $body['serviceProvider'] = [
                'reference' => 'Organization/' . $this->organizationId,
            ];

            $response = $this->satusehatClient->post('Encounter', $body);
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

            $isDuplicate = false;
            $messages = [];
            $issues = $resource->issue ?? [];
            foreach (is_array($issues) ? $issues : [] as $issue) {
                $messages[] = trim(($issue->details->text ?? $issue->code ?? '') . ' ' . ($issue->diagnostics ?? ''));
                if (($issue->code ?? '') === 'duplicate') {
                    $isDuplicate = true;
                }
            }
            $getUrl = null;
            if ($isDuplicate) {
                $lookup = null;
                $existing = $this->resourceRecovery->findEncounter($listdata->EPISODE_ID, $lookup);
                $lookupStatus = $lookup->getStatusCode();
                if ($lookupStatus === 429) {
                    $this->setRateLimitResult($lookup, $result);
                    $batchResults[] = $result;
                    break;
                }
                $result['upstream_status'] = $lookupStatus;
                if ($existing === null || ($existing->subject->reference ?? '') !== $body['subject']['reference'] || ($existing->class->code ?? '') !== 'AMB') {
                    $result['status'] = 'Check Failed';
                    $result['message'] = 'Encounter rawat inap belum ditemukan secara unik untuk pasien yang sama.';
                    $batchResults[] = $result;
                    continue;
                }
                $resource = $existing;
                $responsecode = $lookupStatus;
                $getUrl = $this->satusehatClient->getLastGetUrl($lookup);
            }
            if ($responsecode < 200 || $responsecode >= 300 || ($resource->resourceType ?? '') !== 'Encounter' || empty($resource->id)) {
                $result['status'] = 'Upstream Error';
                $result['message'] = 'Pengiriman Encounter INC bayi gagal. HTTP ' . $responsecode . '. ' . substr(implode(' | ', $messages), 0, 150);
                $batchResults[] = $result;
                continue;
            }
            $saved = $this->resourceLogModel->saveResource(
                $listdata,
                $body,
                $resource,
                $responsecode,
                $this->environment,
                '5',
                $getUrl
            );
            $result['status'] = $saved ? 'Success' : 'Log Failed';
            $result['message'] = $saved ? 'Encounter INC bayi tersedia dan log tersimpan.' : 'Encounter tersedia, tetapi log gagal tersimpan. Periksa sebelum mengirim ulang.';
            $result['satusehat_id'] = $resource->id;
            $batchResults[] = $result;
        }
        return $this->response->setJSON([
            'results' => $batchResults,
        ]);
    }

    public function EncounterRIANC(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $resultmodels = $this->encounterModel->kunjunganrawatinapanc($this->environment);
        if ($resultmodels === []) {
            return $this->response->setJSON([
                'message' => 'Tidak ada Encounter rawat inap ANC yang perlu diproses.',
                'results' => [],
            ]);
        }

        $batchResults = [];
        $processed = [];
        foreach ($resultmodels as $listdata) {
            if (isset($processed[$listdata->EPISODE_ID])) {
                continue;
            }
            $processed[$listdata->EPISODE_ID] = true;
            $result = [];
            $body = [];
            $data = [];
            $result['episode_id'] = $listdata->EPISODE_ID;
            $result['resource_type'] = 'Encounter';
            $result['satusehat_id'] = null;
            $result['upstream_status'] = null;

            if (! $this->isDevelopment) {
                $data['patient']['id']        = $listdata->PATIENTID;
                $data['patient']['mr']        = $listdata->PATIENTMR;
                $data['patient']['name']      = $listdata->PATIENTNAME;
                $data['practitioner']['id']   = $listdata->PRACTITIONERID;
                $data['practitioner']['name'] = $listdata->PRACTITIONERNAME;
                $data['location']['id']       = $listdata->LOCATIONID;
                $data['location']['name']     = $listdata->LOCATIONNAME;
            } else {
                $data['patient']['id']        = SatusehatSandboxFixtures::getRandomPatient()['ihs'];
                $data['patient']['mr']        = '123456';
                $data['patient']['name']      = $listdata->PATIENTNAME;
                $data['practitioner']['id']   = SatusehatSandboxFixtures::getRandomPractitioner()['ihs'];
                $data['practitioner']['name'] = $listdata->PRACTITIONERNAME;
                $data['location']['id']       = '91b6b664-929e-4b67-802a-a0a86a607a0c';
                $data['location']['name']     = $listdata->LOCATIONNAME;
            }

            if (strtotime($listdata->PERIODSTART ?? '') === false || empty($data['location']['id'])) {
                $result['status'] = 'Check Failed';
                $result['message'] = 'Waktu masuk atau lokasi rawat inap ANC belum valid.';
                $batchResults[] = $result;
                continue;
            }

            $body['resourceType'] = 'Encounter';
            $body['identifier'] = [
                [
                    'system' => 'http://sys-ids.kemkes.go.id/encounter/' . $this->organizationId,
                    'value' => $listdata->EPISODE_ID,
                ],
            ];
            if (! empty($listdata->EOCID)) {
                // $body['episodeOfCare'] = [
                //     [
                //         'reference' => 'EpisodeOfCare/' . $listdata->EOCID,
                //     ],
                // ];
            }
            $body['status'] = 'in-progress';
            $body['class'] = [
                'system' => 'http://terminology.hl7.org/CodeSystem/v3-ActCode',
                'code' => 'IMP',
                'display' => 'inpatient encounter',
            ];
            $body['serviceType'] = [
                'coding' => [
                    [
                        'system' => 'http://terminology.hl7.org/CodeSystem/service-type',
                        'code' => '186',
                        'display' => 'Obstetrics & Gynaecology',
                    ],
                ],
            ];
            $body['subject'] = [
                'reference' => 'Patient/' . $data['patient']['id'],
                'display' => $data['patient']['name'],
            ];
            $body['participant'] = [
                [
                    'type' => [
                        [
                            'coding' => [
                                [
                                    'system' => 'http://terminology.hl7.org/CodeSystem/v3-ParticipationType',
                                    'code' => 'ATND',
                                    'display' => 'attender',
                                ],
                            ],
                        ],
                    ],
                    'individual' => [
                        'reference' => 'Practitioner/' . $data['practitioner']['id'],
                        'display' => $data['practitioner']['name'],
                    ],
                ],
            ];
            $body['period'] = [
                'start' => $listdata->PERIODSTART,
            ];
            $body['location'] = [
                [
                    'location' => [
                        'reference' => 'Location/' . $data['location']['id'],
                        'display' => $data['location']['name'],
                    ],
                ],
            ];
            $body['statusHistory'] = [
                [
                    'status' => 'in-progress',
                    'period' => [
                        'start' => $listdata->PERIODSTART,
                    ],
                ],
            ];
            $body['serviceProvider'] = [
                'reference' => 'Organization/' . $this->organizationId,
            ];

            $response = $this->satusehatClient->post('Encounter', $body);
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

            $isDuplicate = false;
            $messages = [];
            $issues = $resource->issue ?? [];
            foreach (is_array($issues) ? $issues : [] as $issue) {
                $messages[] = trim(($issue->details->text ?? $issue->code ?? '') . ' ' . ($issue->diagnostics ?? ''));
                if (($issue->code ?? '') === 'duplicate') {
                    $isDuplicate = true;
                }
            }
            $getUrl = null;
            if ($isDuplicate) {
                $lookup = null;
                $existing = $this->resourceRecovery->findEncounter($listdata->EPISODE_ID, $lookup);
                $lookupStatus = $lookup->getStatusCode();
                if ($lookupStatus === 429) {
                    $this->setRateLimitResult($lookup, $result);
                    $batchResults[] = $result;
                    break;
                }
                $result['upstream_status'] = $lookupStatus;
                if ($existing === null || ($existing->subject->reference ?? '') !== $body['subject']['reference'] || ($existing->class->code ?? '') !== 'IMP') {
                    $result['status'] = 'Check Failed';
                    $result['message'] = 'Encounter rawat inap belum ditemukan secara unik untuk pasien yang sama.';
                    $batchResults[] = $result;
                    continue;
                }
                $resource = $existing;
                $responsecode = $lookupStatus;
                $getUrl = $this->satusehatClient->getLastGetUrl($lookup);
            }
            if ($responsecode < 200 || $responsecode >= 300 || ($resource->resourceType ?? '') !== 'Encounter' || empty($resource->id)) {
                $result['status'] = 'Upstream Error';
                $result['message'] = 'Pengiriman Encounter rawat inap ANC gagal. HTTP ' . $responsecode . '. ' . substr(implode(' | ', $messages), 0, 150);
                $batchResults[] = $result;
                continue;
            }
            $saved = $this->resourceLogModel->saveResource(
                $listdata,
                $body,
                $resource,
                $responsecode,
                $this->environment,
                '4',
                $getUrl
            );
            $result['status'] = $saved ? 'Success' : 'Log Failed';
            $result['message'] = $saved ? 'Encounter rawat inap ANC tersedia dan log tersimpan.' : 'Encounter tersedia, tetapi log gagal tersimpan. Periksa sebelum mengirim ulang.';
            $result['satusehat_id'] = $resource->id;
            $batchResults[] = $result;
        }
        return $this->response->setJSON([
            'results' => $batchResults,
        ]);
    }

    public function EncounterRJ(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $resultmodels = $this->encounterModel->kunjunganrawatjalan($this->environment);

        if ($resultmodels === []) {
            return $this->response->setJSON([
                'message' => 'Tidak ada pasien yang perlu diproses.',
                'results' => [],
            ]);
        }

        $batchResults = [];

        foreach ($resultmodels as $listdata) {
            $result = [];
            $body   = [];
            $data   = [];
            $uuidencounter = Uuid::v4();

            $result['episode_id']      = $listdata->EPISODE_ID ?? null;
            $result['resource_type']   = 'Encounter';
            $result['satusehat_id']    = null;
            $result['upstream_status'] = null;

            if (! $this->isDevelopment) {
                $data['patient']['id']        = $listdata->PATIENTID;
                $data['patient']['mr']        = $listdata->PATIENTMR;
                $data['patient']['name']      = $listdata->PATIENTNAME;
                $data['practitioner']['id']   = $listdata->PRACTITIONERID;
                $data['practitioner']['name'] = $listdata->PRACTITIONERNAME;
                $data['location']['id']       = $listdata->LOCATIONID;
                $data['location']['name']     = $listdata->LOCATIONNAME;
            } else {
                $data['patient']['id']        = SatusehatSandboxFixtures::getRandomPatient()['ihs'];
                $data['patient']['mr']        = '123456';
                $data['patient']['name']      = $listdata->PATIENTNAME;
                $data['practitioner']['id']   = SatusehatSandboxFixtures::getRandomPractitioner()['ihs'];
                $data['practitioner']['name'] = $listdata->PRACTITIONERNAME;
                $data['location']['id']       = '91b6b664-929e-4b67-802a-a0a86a607a0c';
                $data['location']['name']     = $listdata->LOCATIONNAME;
            }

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
                        'system' => 'http://sys-ids.kemkes.go.id/encounter/' . $this->organizationId,
                        'use'    => 'official',
                        'value'  => $listdata->EPISODE_ID,
                    ],
                ],
                'subject' => [
                    'reference' => 'Patient/' . $data['patient']['id'],
                    'display'   => $data['patient']['name'],
                ],
                'serviceProvider' => [
                    'reference' => 'Organization/' . $this->organizationId,
                ],
                'period' => [
                    'start' => $listdata->PERIODSTART,
                    'end'   => $listdata->FINISH,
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
                            'start' => $listdata->PERIODSTART,
                            'end'   => $listdata->FINISH,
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
                if (!empty($listdata->$field) && $listdata->$field !== 'T+00:00') {
                    $body['entry'][0]['resource']['statusHistory'][] = [
                        'status' => $status,
                        'period' => [
                            'start' => $listdata->{$field},
                            'end'   => $listdata->{$field},
                        ],
                    ];
                }
            }

            if (!empty($listdata->INPROGRESSSTART) && !empty($listdata->INPROGRESSEND) && $listdata->INPROGRESSSTART !== 'T+00:00' && $listdata->INPROGRESSEND !== 'T+00:00') {
                $body['entry'][0]['resource']['statusHistory'][] = [
                    'status' => 'in-progress',
                    'period' => [
                        'start' => $listdata->INPROGRESSSTART,
                        'end'   => strtotime($listdata->INPROGRESSEND) < strtotime($listdata->INPROGRESSSTART) ? $listdata->INPROGRESSSTART : $listdata->INPROGRESSEND,
                    ],
                ];
            }

            foreach (explode('|', (string) ($listdata->CONDITION ?? '')) as $condition) {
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
                                'system' => 'http://sys-ids.kemkes.go.id/condition/' . $this->organizationId,
                                'use' => 'official',
                                'value' => $listdata->EPISODE_ID,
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

                if (!empty($listdata->INPROGRESSEND) && $listdata->INPROGRESSEND !== 'T+00:00') {
                    $body['entry'][count($body['entry']) - 1]['resource']['onsetDateTime'] = $listdata->INPROGRESSEND;
                    $body['entry'][count($body['entry']) - 1]['resource']['recordedDate']  = $listdata->INPROGRESSEND;
                }
            }

            $response     = $this->satusehatClient->postBundle($body);
            $responsecode = $response->getStatusCode();
            $resource     = json_decode($response->getBody());

            if ($responsecode === 429) {
                $this->setRateLimitResult($response, $result);
                $batchResults[] = $result;
                break;
            }

            $result['upstream_status'] = $responsecode;

            if (env('DEBUG', false) === true) {
                return $this->response->setJSON($resource);
            }

            $entries = $resource->entry ?? [];
            $hasError = false;
            $isDuplicate = false;
            $issues   = $resource->issue ?? [];
            $messages = [];

            foreach (is_array($issues) ? $issues : [] as $issue) {
                $hasError    = $hasError || in_array($issue->severity ?? '', ['error', 'fatal'], true);
                $text        = $issue->details->text ?? $issue->code ?? '';
                $diagnostics = $issue->diagnostics ?? '';
                $messages[]  = $text . ' ' . $diagnostics;

                if (($resource->resourceType ?? null) === 'OperationOutcome' && in_array($issue->severity ?? '', ['error', 'fatal'], true) && preg_match("~Code not found: '([A-Za-z0-9.-]{1,10})' in system: http://hl7\\.org/fhir/sid/icd-10(?:\\s|$)~", $text, $matches)) {
                    $savedCode = $this->icdExcludeModel->saveCode($matches[1], $listdata->LOKASI_ID ?? '001');

                    if (!$savedCode) {
                        $messages[] = 'Kode ICD gagal disimpan ke daftar pengecualian.';
                    }

                }

                if (($resource->resourceType ?? null) === 'OperationOutcome' && ($issue->code ?? null) === 'duplicate') {
                    $isDuplicate = true;
                }
            }

            if ($isDuplicate) {
                $result['status']  = 'Check Failed';
                $result['message'] = 'Encounter belum ditemukan secara unik. Periksa sebelum mengirim ulang.';
                $lookup            = null;
                $conditions        = null;

                $encounter = $this->resourceRecovery->findEncounter($listdata->EPISODE_ID, $lookup);
                if ($encounter !== null) {
                    $encounterGetUrl = $this->satusehatClient->getLastGetUrl($lookup);
                    [$lookup, $conditions] = $this->resourceRecovery->findConditions($encounter);
                    $conditionGetUrl = $this->satusehatClient->getLastGetUrl($lookup);
                }

                $result['upstream_status'] = $lookup instanceof ResponseInterface ? $lookup->getStatusCode() : null;
                if ($lookup instanceof ResponseInterface && $result['upstream_status'] === 429) {
                    $this->setRateLimitResult($lookup, $result);
                    $batchResults[] = $result;
                    break;
                }

                if ($encounter === null) {
                    $batchResults[] = $result;
                    continue;
                }

                if ($conditions === null) {
                    $result['message']       = 'Encounter ditemukan, tetapi pencarian Condition belum lengkap. Log belum disimpan.';
                    $result['satusehat_id']  = $encounter->id;

                    $batchResults[] = $result;
                    continue;
                }

                $resources     = array_merge([$encounter], $conditions);
                $body          = [];
                $body['entry'] = [];
                $entries       = [];
                $getUrls       = [];

                foreach ($resources as $resource) {
                    $getUrls[] = $resource->resourceType === 'Encounter' ? $encounterGetUrl : $conditionGetUrl;
                    $body['entry'][] = [
                        'resource' => [
                            'resourceType' => $resource->resourceType,
                            'identifier' => array_map(static fn($identifier) => (array) $identifier, $resource->identifier ?? []),
                            'subject' => [
                                'reference' => $resource->subject->reference ?? null,
                                'display' => $resource->subject->display ?? (
                                    ($resource->subject->reference ?? null) === 'Patient/' . $data['patient']['id']
                                        ? $data['patient']['name']
                                        : null
                                ),
                            ],
                        ],
                    ];
                    $entries[] = (object) ['response' => (object) [
                        'resourceType' => $resource->resourceType,
                        'resourceID' => $resource->id,
                        'status' => '200 OK',
                        'lastModified' => $resource->meta->lastUpdated ?? null,
                        'etag' => isset($resource->meta->versionId) ? 'W/"' . $resource->meta->versionId . '"' : null,
                    ]];
                }

                $saved = $this->resourceLogModel->saveBundle($listdata, $body, $entries, $this->environment, '1', $getUrls);

                foreach ($resources as $resource) {
                    $result = [];

                    $result['status'] = $saved ? 'Success' : 'Log Failed';
                    $result['message'] = $saved ? 'Resource sudah ada. Log lokal berhasil dipulihkan.' : 'Log gagal disimpan. Periksa sebelum mengirim ulang.';
                    $result['upstream_status'] = 200;
                    $result['episode_id'] = $listdata->EPISODE_ID;
                    $result['resource_type'] = $resource->resourceType;
                    $result['satusehat_id'] = $resource->id;

                    $batchResults[] = $result;
                }

                continue;
            }

            if ($responsecode < 200 || $responsecode >= 300 || $hasError) {
                $result['status']        = 'Upstream Error';
                $result['message']       = substr(implode(' ', $messages), 0, 100);
                $result['episode_id']    = $listdata->EPISODE_ID ?? null;
                $result['resource_type'] = 'Encounter';

                $batchResults[] = $result;
                continue;
            }

            if (($resource->type ?? null) !== 'transaction-response' || !is_array($entries) || $entries === []) {
                $result['status']        = 'Invalid Response';
                $result['message']       = 'Respons Bundle tidak berisi hasil transaksi.';
                $result['episode_id']    = $listdata->EPISODE_ID ?? null;
                $result['resource_type'] = 'Encounter';

                $batchResults[] = $result;
                continue;
            }

            $saved = $this->resourceLogModel->saveBundle($listdata, $body, $entries, $this->environment, '1');

            foreach ($entries as $entry) {
                $result           = [];
                $resourceResponse = $entry->response ?? null;
                $resourceStatus   = (int) ($resourceResponse->status ?? 0);

                $result['status']          = $resourceStatus;
                $result['message']         = $resourceResponse->status ?? 'Status resource tidak tersedia.';
                if ($resourceStatus >= 200 && $resourceStatus < 300) {
                    $result['status'] = $saved ? 'Success' : 'Log Failed';
                    if (! $saved) {
                        $result['message'] = 'Resource sudah dibuat, tetapi log gagal disimpan. Periksa sebelum mengirim ulang.';
                    }
                }
                $result['upstream_status'] = $resourceStatus ?: $responsecode;
                $result['episode_id']      = $listdata->EPISODE_ID ?? null;
                $result['resource_type']   = $resourceResponse->resourceType ?? null;
                $result['satusehat_id']    = $resourceResponse->resourceID ?? null;

                $batchResults[] = $result;
            }
        }


        return $this->response->setJSON([
            'results' => $batchResults,
        ]);
    }

    public function EncounterIGD(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $resultmodels = $this->encounterModel->kunjunganigd($this->environment);

        if ($resultmodels === []) {
            return $this->response->setJSON([
                'message' => 'Tidak ada pasien yang perlu diproses.',
                'results' => [],
            ]);
        }

        $batchResults = [];

        foreach ($resultmodels as $listdata) {
            $result = [];
            $body   = [];
            $data   = [];
            $uuidencounter = Uuid::v4();

            $result['episode_id']      = $listdata->EPISODE_ID ?? null;
            $result['resource_type']   = 'Encounter';
            $result['satusehat_id']    = null;
            $result['upstream_status'] = null;

            if (! $this->isDevelopment) {
                $data['patient']['id']        = $listdata->PATIENTID;
                $data['patient']['mr']        = $listdata->PATIENTMR;
                $data['patient']['name']      = $listdata->PATIENTNAME;
                $data['practitioner']['id']   = $listdata->PRACTITIONERID;
                $data['practitioner']['name'] = $listdata->PRACTITIONERNAME;
                $data['location']['id']       = $listdata->LOCATIONID;
                $data['location']['name']     = $listdata->LOCATIONNAME;
            } else {
                $data['patient']['id']        = SatusehatSandboxFixtures::getRandomPatient()['ihs'];
                $data['patient']['mr']        = '123456';
                $data['patient']['name']      = $listdata->PATIENTNAME;
                $data['practitioner']['id']   = SatusehatSandboxFixtures::getRandomPractitioner()['ihs'];
                $data['practitioner']['name'] = $listdata->PRACTITIONERNAME;
                $data['location']['id']       = '91b6b664-929e-4b67-802a-a0a86a607a0c';
                $data['location']['name']     = $listdata->LOCATIONNAME;
            }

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
                        'system' => 'http://sys-ids.kemkes.go.id/encounter/' . $this->organizationId,
                        'use'    => 'official',
                        'value'  => $listdata->EPISODE_ID,
                    ],
                ],
                'subject' => [
                    'reference' => 'Patient/' . $data['patient']['id'],
                    'display'   => $data['patient']['name'],
                ],
                'serviceProvider' => [
                    'reference' => 'Organization/' . $this->organizationId,
                ],
                'period' => [
                    'start' => $listdata->PERIODSTART,
                    'end'   => $listdata->FINISH,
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
                            'start' => $listdata->PERIODSTART,
                            'end'   => $listdata->FINISH,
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
                if (!empty($listdata->$field) && $listdata->$field !== 'T+00:00') {
                    $body['entry'][0]['resource']['statusHistory'][] = [
                        'status' => $status,
                        'period' => [
                            'start' => $listdata->{$field},
                            'end'   => $listdata->{$field},
                        ],
                    ];
                }
            }

            // if (!empty($listdata->INPROGRESSSTART) && !empty($listdata->INPROGRESSEND)
            //     && $listdata->INPROGRESSSTART !== 'T+00:00' && $listdata->INPROGRESSEND !== 'T+00:00') {
            //     $body['entry'][0]['resource']['statusHistory'][] = [
            //         'status' => 'in-progress',
            //         'period' => [
            //             'start' => $listdata->INPROGRESSSTART,
            //             'end'   => strtotime($listdata->INPROGRESSEND) < strtotime($listdata->INPROGRESSSTART) ? $listdata->INPROGRESSSTART : $listdata->INPROGRESSEND,
            //         ],
            //     ];
            // }

            foreach (explode('|', (string) ($listdata->CONDITION ?? '')) as $condition) {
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
                                'system' => 'http://sys-ids.kemkes.go.id/condition/' . $this->organizationId,
                                'use' => 'official',
                                'value' => $listdata->EPISODE_ID,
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

                // if (!empty($listdata->INPROGRESSEND) && $listdata->INPROGRESSEND !== 'T+00:00') {
                //     $body['entry'][count($body['entry']) - 1]['resource']['onsetDateTime'] = $listdata->INPROGRESSEND;
                //     $body['entry'][count($body['entry']) - 1]['resource']['recordedDate']  = $listdata->INPROGRESSEND;
                // }
            }

            $response     = $this->satusehatClient->postBundle($body);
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

            $entries = $resource->entry ?? [];
            $hasError = false;
            $isDuplicate = false;
            $issues   = $resource->issue ?? [];
            $messages = [];

            foreach (is_array($issues) ? $issues : [] as $issue) {
                $hasError    = $hasError || in_array($issue->severity ?? '', ['error', 'fatal'], true);
                $text        = $issue->details->text ?? $issue->code ?? '';
                $diagnostics = $issue->diagnostics ?? '';
                $messages[]  = $text . ' ' . $diagnostics;

                if (($resource->resourceType ?? null) === 'OperationOutcome' && in_array($issue->severity ?? '', ['error', 'fatal'], true) && preg_match("~Code not found: '([A-Za-z0-9.-]{1,10})' in system: http://hl7\\.org/fhir/sid/icd-10(?:\\s|$)~", $text, $matches)) {
                    $savedCode = $this->icdExcludeModel->saveCode($matches[1], $listdata->LOKASI_ID ?? '001');

                    if (!$savedCode) {
                        $messages[] = 'Kode ICD gagal disimpan ke daftar pengecualian.';
                    }

                }

                if (($resource->resourceType ?? null) === 'OperationOutcome' && ($issue->code ?? null) === 'duplicate') {
                    $isDuplicate = true;
                }
            }

            if ($isDuplicate) {
                $result['status']          = 'Check Failed';
                $result['message']         = 'Encounter belum ditemukan secara unik. Periksa sebelum mengirim ulang.';
                $lookup = null;
                $conditions = null;
                $encounter = $this->resourceRecovery->findEncounter($listdata->EPISODE_ID, $lookup);
                if ($encounter !== null) {
                    $encounterGetUrl = $this->satusehatClient->getLastGetUrl($lookup);
                    [$lookup, $conditions] = $this->resourceRecovery->findConditions($encounter);
                    $conditionGetUrl = $this->satusehatClient->getLastGetUrl($lookup);
                }

                $result['upstream_status'] = $lookup instanceof ResponseInterface ? $lookup->getStatusCode() : null;
                if ($lookup instanceof ResponseInterface && $result['upstream_status'] === 429) {
                    $this->setRateLimitResult($lookup, $result);
                    $batchResults[] = $result;
                    break;
                }

                if ($encounter === null) {
                    $batchResults[] = $result;
                    continue;
                }
                if ($conditions === null) {
                    $result['message'] = 'Encounter ditemukan, tetapi pencarian Condition belum lengkap. Log belum disimpan.';
                    $result['satusehat_id'] = $encounter->id;

                    $batchResults[] = $result;
                    continue;
                }

                $resources = array_merge([$encounter], $conditions);
                $body = [];
                $body['entry'] = [];
                $entries   = [];
                $getUrls   = [];

                foreach ($resources as $resource) {
                    $getUrls[] = $resource->resourceType === 'Encounter' ? $encounterGetUrl : $conditionGetUrl;
                    $body['entry'][] = [
                        'resource' => [
                            'resourceType' => $resource->resourceType,
                            'identifier' => array_map(static fn($identifier) => (array) $identifier, $resource->identifier ?? []),
                            'subject' => [
                                'reference' => $resource->subject->reference ?? null,
                                'display' => $resource->subject->display ?? (
                                    ($resource->subject->reference ?? null) === 'Patient/' . $data['patient']['id']
                                        ? $data['patient']['name']
                                        : null
                                ),
                            ],
                        ],
                    ];
                    $entries[] = (object) ['response' => (object) [
                        'resourceType' => $resource->resourceType,
                        'resourceID' => $resource->id,
                        'status' => '200 OK',
                        'lastModified' => $resource->meta->lastUpdated ?? null,
                        'etag' => isset($resource->meta->versionId) ? 'W/"' . $resource->meta->versionId . '"' : null,
                    ]];
                }

                $saved = $this->resourceLogModel->saveBundle($listdata, $body, $entries, $this->environment, '2', $getUrls);


                foreach ($resources as $resource) {
                    $result = [];

                    $result['status'] = $saved ? 'Success' : 'Log Failed';
                    $result['message'] = $saved ? 'Resource sudah ada. Log lokal berhasil dipulihkan.' : 'Log gagal disimpan. Periksa sebelum mengirim ulang.';
                    $result['upstream_status'] = 200;
                    $result['episode_id'] = $listdata->EPISODE_ID;
                    $result['resource_type'] = $resource->resourceType;
                    $result['satusehat_id'] = $resource->id;
                    $batchResults[] = $result;
                }

                continue;
            }

            if ($responsecode < 200 || $responsecode >= 300 || $hasError) {
                $result['status']        = 'Upstream Error';
                $result['message']       = substr(implode(' ', $messages), 0, 100);
                $result['episode_id']    = $listdata->EPISODE_ID ?? null;
                $result['resource_type'] = 'Encounter';

                $batchResults[] = $result;
                continue;
            }

            if (($resource->type ?? null) !== 'transaction-response' || !is_array($entries) || $entries === []) {
                $result['status']        = 'Invalid Response';
                $result['message']       = 'Respons Bundle tidak berisi hasil transaksi.';
                $result['episode_id']    = $listdata->EPISODE_ID ?? null;
                $result['resource_type'] = 'Encounter';

                $batchResults[] = $result;
                continue;
            }

            $saved = $this->resourceLogModel->saveBundle($listdata, $body, $entries, $this->environment, '2');

            foreach ($entries as $entry) {
                $result           = [];
                $resourceResponse = $entry->response ?? null;
                $resourceStatus   = (int) ($resourceResponse->status ?? 0);

                $result['status']          = $resourceStatus;
                $result['message']         = $resourceResponse->status ?? 'Status resource tidak tersedia.';
                if ($resourceStatus >= 200 && $resourceStatus < 300) {
                    $result['status'] = $saved ? 'Success' : 'Log Failed';
                    if (! $saved) {
                        $result['message'] = 'Resource sudah dibuat, tetapi log gagal disimpan. Periksa sebelum mengirim ulang.';
                    }
                }
                $result['upstream_status'] = $resourceStatus ?: $responsecode;
                $result['episode_id']      = $listdata->EPISODE_ID ?? null;
                $result['resource_type']   = $resourceResponse->resourceType ?? null;
                $result['satusehat_id']    = $resourceResponse->resourceID ?? null;

                $batchResults[] = $result;
            }
        }


        return $this->response->setJSON([
            'results' => $batchResults,
        ]);
    }

    public function EncounterRI(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $resultmodels = $this->encounterModel->kunjunganrawatinap($this->environment);

        if ($resultmodels === []) {
            return $this->response->setJSON([
                'message' => 'Tidak ada Encounter rawat inap yang perlu diproses.',
                'results' => [],
            ]);
        }

        $batchResults = [];

        foreach ($resultmodels as $listdata) {
            $result = [];
            $body   = [];
            $data   = [];
            $uuidencounter = Uuid::v4();

            $result['episode_id']      = $listdata->EPISODE_ID ?? null;
            $result['resource_type']   = 'Encounter';
            $result['satusehat_id']    = null;
            $result['upstream_status'] = null;

            if (! $this->isDevelopment) {
                $data['patient']['id']        = $listdata->PATIENTID;
                $data['patient']['mr']        = $listdata->PATIENTMR;
                $data['patient']['name']      = $listdata->PATIENTNAME;
                $data['practitioner']['id']   = $listdata->PRACTITIONERID;
                $data['practitioner']['name'] = $listdata->PRACTITIONERNAME;
                $data['location']['id']       = $listdata->LOCATIONID;
                $data['location']['name']     = $listdata->LOCATIONNAME;
            } else {
                $data['patient']['id']        = SatusehatSandboxFixtures::getRandomPatient()['ihs'];
                $data['patient']['mr']        = '123456';
                $data['patient']['name']      = $listdata->PATIENTNAME;
                $data['practitioner']['id']   = SatusehatSandboxFixtures::getRandomPractitioner()['ihs'];
                $data['practitioner']['name'] = $listdata->PRACTITIONERNAME;
                $data['location']['id']       = '91b6b664-929e-4b67-802a-a0a86a607a0c';
                $data['location']['name']     = $listdata->LOCATIONNAME;
            }

            $start = strtotime($listdata->PERIODSTART ?? '');
            $finish = strtotime($listdata->FINISH ?? '');
            if ($start === false || $finish === false || $finish < $start) {
                $result['status'] = 'Check Failed';
                $result['message'] = 'Waktu masuk atau selesai rawat inap tidak valid.';
                $batchResults[] = $result;
                continue;
            }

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
                    'code'    => 'IMP',
                    'display' => 'inpatient encounter',
                ],
                'identifier' => [
                    [
                        'system' => 'http://sys-ids.kemkes.go.id/encounter/' . $this->organizationId,
                        'use'    => 'official',
                        'value'  => $listdata->EPISODE_ID,
                    ],
                ],
                'subject' => [
                    'reference' => 'Patient/' . $data['patient']['id'],
                    'display'   => $data['patient']['name'],
                ],
                'serviceProvider' => [
                    'reference' => 'Organization/' . $this->organizationId,
                ],
                'period' => [
                    'start' => $listdata->PERIODSTART,
                    'end'   => $listdata->FINISH,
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
                            'start' => $listdata->PERIODSTART,
                            'end'   => $listdata->FINISH,
                        ],
                    ],
                ],
            ];

            $body['entry'][0]['resource']['statusHistory'] = [
                [
                    'status' => 'arrived',
                    'period' => [
                        'start' => $listdata->PERIODSTART,
                        'end' => $listdata->PERIODSTART,
                    ],
                ],
                [
                    'status' => 'in-progress',
                    'period' => [
                        'start' => $listdata->PERIODSTART,
                        'end' => $listdata->FINISH,
                    ],
                ],
                [
                    'status' => 'finished',
                    'period' => [
                        'start' => $listdata->FINISH,
                        'end' => $listdata->FINISH,
                    ],
                ],
            ];

            foreach (explode('|', (string) ($listdata->CONDITION ?? '')) as $condition) {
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
                                'system' => 'http://sys-ids.kemkes.go.id/condition/' . $this->organizationId,
                                'use' => 'official',
                                'value' => $listdata->EPISODE_ID,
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

            }

            $response     = $this->satusehatClient->postBundle($body);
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

            $entries = $resource->entry ?? [];
            $hasError = false;
            $isDuplicate = false;
            $issues   = $resource->issue ?? [];
            $messages = [];

            foreach (is_array($issues) ? $issues : [] as $issue) {
                $hasError    = $hasError || in_array($issue->severity ?? '', ['error', 'fatal'], true);
                $text        = $issue->details->text ?? $issue->code ?? '';
                $diagnostics = $issue->diagnostics ?? '';
                $messages[]  = $text . ' ' . $diagnostics;

                if (($resource->resourceType ?? null) === 'OperationOutcome' && in_array($issue->severity ?? '', ['error', 'fatal'], true) && preg_match("~Code not found: '([A-Za-z0-9.-]{1,10})' in system: http://hl7\\.org/fhir/sid/icd-10(?:\\s|$)~", $text, $matches)) {
                    $savedCode = $this->icdExcludeModel->saveCode($matches[1], $listdata->LOKASI_ID ?? '001');

                    if (!$savedCode) {
                        $messages[] = 'Kode ICD gagal disimpan ke daftar pengecualian.';
                    }

                }

                if (($resource->resourceType ?? null) === 'OperationOutcome' && ($issue->code ?? null) === 'duplicate') {
                    $isDuplicate = true;
                }
            }

            if ($isDuplicate) {
                $result['status']          = 'Check Failed';
                $result['message']         = 'Encounter belum ditemukan secara unik. Periksa sebelum mengirim ulang.';
                $lookup = null;
                $conditions = null;
                $encounter = $this->resourceRecovery->findEncounter($listdata->EPISODE_ID, $lookup);
                if ($encounter !== null && (($encounter->subject->reference ?? null) !== 'Patient/' . $data['patient']['id'] || ($encounter->class->code ?? null) !== 'IMP')) {
                    $encounter = null;
                }
                if ($encounter !== null) {
                    $identifierMatches = false;
                    foreach ($encounter->identifier ?? [] as $identifier) {
                        if (($identifier->system ?? null) === 'http://sys-ids.kemkes.go.id/encounter/' . $this->organizationId && ($identifier->value ?? null) === $listdata->EPISODE_ID) {
                            $identifierMatches = true;
                        }
                    }
                    if (! $identifierMatches) {
                        $encounter = null;
                    }
                }
                if ($encounter !== null) {
                    $encounterGetUrl = $this->satusehatClient->getLastGetUrl($lookup);
                    [$lookup, $conditions] = $this->resourceRecovery->findConditions($encounter);
                    $conditionGetUrl = $this->satusehatClient->getLastGetUrl($lookup);
                }

                $result['upstream_status'] = $lookup instanceof ResponseInterface ? $lookup->getStatusCode() : null;
                if ($lookup instanceof ResponseInterface && $result['upstream_status'] === 429) {
                    $this->setRateLimitResult($lookup, $result);
                    $batchResults[] = $result;
                    break;
                }

                if ($encounter === null) {
                    $batchResults[] = $result;
                    continue;
                }
                if ($conditions === null) {
                    $result['message'] = 'Encounter ditemukan, tetapi pencarian Condition belum lengkap. Log belum disimpan.';
                    $result['satusehat_id'] = $encounter->id;

                    $batchResults[] = $result;
                    continue;
                }

                $resources = array_merge([$encounter], $conditions);
                $body = [];
                $body['entry'] = [];
                $entries   = [];
                $getUrls   = [];

                foreach ($resources as $resource) {
                    $getUrls[] = $resource->resourceType === 'Encounter' ? $encounterGetUrl : $conditionGetUrl;
                    $body['entry'][] = [
                        'resource' => [
                            'resourceType' => $resource->resourceType,
                            'identifier' => array_map(static fn($identifier) => (array) $identifier, $resource->identifier ?? []),
                            'subject' => [
                                'reference' => $resource->subject->reference ?? null,
                                'display' => $resource->subject->display ?? (
                                    ($resource->subject->reference ?? null) === 'Patient/' . $data['patient']['id']
                                        ? $data['patient']['name']
                                        : null
                                ),
                            ],
                        ],
                    ];
                    $entries[] = (object) ['response' => (object) [
                        'resourceType' => $resource->resourceType,
                        'resourceID' => $resource->id,
                        'status' => '200 OK',
                        'lastModified' => $resource->meta->lastUpdated ?? null,
                        'etag' => isset($resource->meta->versionId) ? 'W/"' . $resource->meta->versionId . '"' : null,
                    ]];
                }

                $saved = $this->resourceLogModel->saveBundle($listdata, $body, $entries, $this->environment, '3', $getUrls);


                foreach ($resources as $resource) {
                    $result = [];

                    $result['status'] = $saved ? 'Success' : 'Log Failed';
                    $result['message'] = $saved ? 'Resource sudah ada. Log lokal berhasil dipulihkan.' : 'Log gagal disimpan. Periksa sebelum mengirim ulang.';
                    $result['upstream_status'] = 200;
                    $result['episode_id'] = $listdata->EPISODE_ID;
                    $result['resource_type'] = $resource->resourceType;
                    $result['satusehat_id'] = $resource->id;
                    $batchResults[] = $result;
                }

                continue;
            }

            if ($responsecode < 200 || $responsecode >= 300 || $hasError) {
                $result['status']        = 'Upstream Error';
                $result['message']       = substr(implode(' ', $messages), 0, 100);
                $result['episode_id']    = $listdata->EPISODE_ID ?? null;
                $result['resource_type'] = 'Encounter';

                $batchResults[] = $result;
                continue;
            }

            if (($resource->resourceType ?? null) !== 'Bundle' || ($resource->type ?? null) !== 'transaction-response' || !is_array($entries) || $entries === []) {
                $result['status']        = 'Invalid Response';
                $result['message']       = 'Respons Bundle tidak berisi hasil transaksi.';
                $result['episode_id']    = $listdata->EPISODE_ID ?? null;
                $result['resource_type'] = 'Encounter';

                $batchResults[] = $result;
                continue;
            }

            $saved = $this->resourceLogModel->saveBundle($listdata, $body, $entries, $this->environment, '3');

            foreach ($entries as $entry) {
                $result           = [];
                $resourceResponse = $entry->response ?? null;
                $resourceStatus   = (int) ($resourceResponse->status ?? 0);

                $result['status']          = $resourceStatus;
                $result['message']         = $resourceResponse->status ?? 'Status resource tidak tersedia.';
                if ($resourceStatus >= 200 && $resourceStatus < 300) {
                    $result['status'] = $saved ? 'Success' : 'Log Failed';
                    if (! $saved) {
                        $result['message'] = 'Resource sudah dibuat, tetapi log gagal disimpan. Periksa sebelum mengirim ulang.';
                    }
                }
                $result['upstream_status'] = $resourceStatus ?: $responsecode;
                $result['episode_id']      = $listdata->EPISODE_ID ?? null;
                $result['resource_type']   = $resourceResponse->resourceType ?? null;
                $result['satusehat_id']    = $resourceResponse->resourceID ?? null;

                $batchResults[] = $result;
            }
        }


        return $this->response->setJSON([
            'results' => $batchResults,
        ]);
    }
}
