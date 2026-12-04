<?php

namespace App\Controllers\Restapi\Satusehat\ServiceRequest;

use App\Controllers\BaseController;
use App\Libraries\SatusehatClient;
use App\Libraries\SatusehatSandboxFixtures;
use App\Models\Satusehat\ServiceRequestModel;
use App\Models\Satusehat\ResourceLogModel;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Satusehat;

class PostServiceRequest extends BaseController
{
    private ServiceRequestModel $serviceRequestModel;
    private ResourceLogModel $resourceLogModel;
    private SatusehatClient $satusehatClient;
    private string $environment;
    private bool $isDevelopment;
    private string $organizationId;

    public function __construct()
    {
        $this->serviceRequestModel = new ServiceRequestModel();
        $this->resourceLogModel = new ResourceLogModel();
        $this->satusehatClient = new SatusehatClient();
        $this->environment = env('CI_ENVIRONMENT');
        $this->isDevelopment = $this->environment === 'development';
        $this->organizationId = (new Satusehat())->organizationId;
    }

    public function ServiceRequestRAD(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $resultmodels = $this->serviceRequestModel->orderradiologi($this->environment);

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
            $result['resource_type']   = 'ServiceRequest';
            $result['satusehat_id']    = null;
            $result['upstream_status'] = null;

            if (! $this->isDevelopment) {
                $data['patient']['id']        = $listdata->PATIENTID;
                $data['patient']['mr']        = $listdata->PATIENTMR;
                $data['patient']['name']      = $listdata->PATIENTNAME;
                $data['practitioner']['id']   = $listdata->PRACTITIONERID;
                $data['practitioner']['name'] = $listdata->PRACTITIONERNAME;
                $data['performer']['id']      = $listdata->PRACTITIONERRADID;
                $data['performer']['name']    = $listdata->PRACTITIONERRADNAME;
            } else {
                $data['patient']['id']        = SatusehatSandboxFixtures::getRandomPatient()['ihs'];
                $data['patient']['mr']        = '123456';
                $data['patient']['name']      = $listdata->PATIENTNAME;
                $data['practitioner']['id']   = SatusehatSandboxFixtures::getRandomPractitioner()['ihs'];
                $data['practitioner']['name'] = $listdata->PRACTITIONERNAME;
                $data['performer']['id']      = SatusehatSandboxFixtures::getRandomPractitioner()['ihs'];
                $data['performer']['name']    = $listdata->PRACTITIONERRADNAME;
            }

            $body['resourceType'] = 'ServiceRequest';
            $body['identifier'] = [
                [
                    'system' => 'http://sys-ids.kemkes.go.id/servicerequest/' . $this->organizationId,
                    'value' => $identifier,
                ],
                [
                    'use' => 'usual',
                    'type' => [
                        'coding' => [
                            [
                                'system' => 'http://terminology.hl7.org/CodeSystem/v2-0203',
                                'code' => 'ACSN',
                            ],
                        ],
                    ],
                    'system' => 'http://sys-ids.kemkes.go.id/acsn/' . $this->organizationId,
                    'value' => (string) $listdata->TRANS_RAD,
                ],
            ];
            $body['status'] = 'active';
            $body['intent'] = 'original-order';
            $body['priority'] = 'routine';
            $body['category'] = [
                [
                    'coding' => [
                        [
                            'system' => 'http://snomed.info/sct',
                            'code' => '363679005',
                            'display' => 'Imaging',
                        ],
                    ],
                ],
            ];
            $body['code'] = [
                'coding' => [
                    [
                        'system' => 'http://loinc.org',
                        'code' => $listdata->LOINCCODE,
                        'display' => $listdata->LOINCDESC,
                    ],
                ],
                'text' => $listdata->NAMAPELAYANAN ?? $listdata->LOINCDESC,
            ];
            $body['subject'] = [
                'reference' => 'Patient/' . $data['patient']['id'],
            ];
            $body['encounter'] = [
                'reference' => 'Encounter/' . $listdata->RESOURCE_ID,
            ];
            $body['occurrenceDateTime'] = $listdata->TGLORDER;
            $body['authoredOn'] = $listdata->TGLORDER;
            $body['requester'] = [
                'reference' => 'Practitioner/' . $data['practitioner']['id'],
                'display' => $data['practitioner']['name'],
            ];
            $body['performer'] = [
                [
                    'reference' => 'Practitioner/' . $data['performer']['id'],
                    'display' => $data['performer']['name'],
                ],
            ];
            if (! empty($listdata->CATATAN)) {
                $body['reasonCode'] = [
                    [
                        'text' => $listdata->CATATAN,
                    ],
                ];
                $body['note'] = [
                    [
                        'text' => $listdata->CATATAN,
                    ],
                ];
            }

            $response = $this->satusehatClient->post('ServiceRequest', $body);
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

            if ($responsecode < 200 || $responsecode >= 300 || ($resource->resourceType ?? null) !== 'ServiceRequest' || empty($resource->id)) {
                $detail = $resource->issue[0]->details->text ?? '';
                $result['status']  = 'Upstream Error';
                $result['message'] = 'Pengiriman ServiceRequest gagal. HTTP ' . $responsecode . '.' . ($detail !== '' ? ' ' . substr($detail, 0, 150) : '');
                $batchResults[] = $result;
                continue;
            }

            $saved = $this->resourceLogModel->saveResource(
                $listdata,
                $body,
                $resource,
                $responsecode,
                $this->environment,
                '1'
            );

            $result['status']          = $saved ? 'Success' : 'Log Failed';
            $result['message']         = $saved ? 'ServiceRequest berhasil dikirim dan log tersimpan.' : 'ServiceRequest sudah dibuat, tetapi log gagal disimpan. Periksa sebelum mengirim ulang.';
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
