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
    private bool $isDevelopment;
    private string $organizationId;

    public function __construct()
    {
        $this->serviceRequestModel = new ServiceRequestModel();
        $this->resourceLogModel = new ResourceLogModel();
        $this->satusehatClient = new SatusehatClient();
        $this->isDevelopment = env('CI_ENVIRONMENT') === 'development';
        $this->organizationId = (new Satusehat())->organizationId;
    }

    public function ServiceRequestRAD(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');

        $environment  = env('CI_ENVIRONMENT');
        $resultmodels = $this->serviceRequestModel->orderradiologi($environment);

        if ($resultmodels === []) {
            return $this->response->setJSON([
                'message' => 'Tidak ada pasien yang perlu diproses.',
                'results' => [],
            ]);
        }

        $batchResults = [];

        foreach ($resultmodels as $patient) {
            $result = [];
            $body   = [];
            $data   = [];

            if (! $this->isDevelopment) {
                $data['patient']['id']        = $patient->PATIENTID;
                $data['patient']['mr']        = $patient->PATIENTMR;
                $data['patient']['name']      = $patient->PATIENTNAME;
                $data['practitioner']['id']   = $patient->PRACTITIONERID;
                $data['practitioner']['name'] = $patient->PRACTITIONERNAME;
                $data['performer']['id']      = $patient->PRACTITIONERRADID;
                $data['performer']['name']    = $patient->PRACTITIONERRADNAME;
                $data['location']['id']       = $patient->LOCATIONID;
                $data['location']['name']     = $patient->LOCATIONNAME;
            } else {
                $data['patient']['id']        = SatusehatSandboxFixtures::getRandomPatient()['ihs'];
                $data['patient']['mr']        = '123456';
                $data['patient']['name']      = $patient->PATIENTNAME;
                $data['practitioner']['id']   = SatusehatSandboxFixtures::getRandomPractitioner()['ihs'];
                $data['practitioner']['name'] = $patient->PRACTITIONERNAME;
                $data['performer']['id']      = SatusehatSandboxFixtures::getRandomPractitioner()['ihs'];
                $data['performer']['name']    = $patient->PRACTITIONERRADNAME;
                $data['location']['id']       = '91b6b664-929e-4b67-802a-a0a86a607a0c';
                $data['location']['name']     = $patient->LOCATIONNAME;
            }

            $identifier = $patient->TRANS_CO . '-' . $patient->TEST_ID;

            $body['resourceType'] = 'ServiceRequest';
            $body['identifier'] = [
                [
                    'system' => 'http://sys-ids.kemkes.go.id/servicerequest/' . $this->organizationId,
                    'value' => $identifier,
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
                        'code' => $patient->LOINCCODE,
                        'display' => $patient->LOINCDESC,
                    ],
                ],
                'text' => $patient->NAMAPELAYANAN ?? $patient->LOINCDESC,
            ];
            $body['subject'] = [
                'reference' => 'Patient/' . $data['patient']['id'],
            ];
            $body['encounter'] = [
                'reference' => 'Encounter/' . $patient->RESOURCE_ID,
            ];
            $body['occurrenceDateTime'] = $patient->TGLORDER;
            $body['authoredOn'] = $patient->TGLORDER;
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
            if (!empty($patient->CATATAN)) {
                $body['reasonCode'] = [
                    [
                        'text' => $patient->CATATAN,
                    ],
                ];
                $body['note'] = [
                    [
                        'text' => $patient->CATATAN,
                    ],
                ];
            }

            $response = $this->satusehatClient->post('ServiceRequest', $body);
            $responsecode = $response->getStatusCode();
            if ($responsecode === 429) {
                $this->setRateLimitResult($response, $result);
                $result['episode_id'] = $patient->EPISODE_ID ?? null;
                $result['resource_type'] = 'ServiceRequest';
                $result['satusehat_id'] = null;
                $batchResults[] = $result;
                break;
            }

            $response     = json_decode($response->getBody());

            if (env('DEBUG', false) === true) {
                return $this->response->setJSON($response);
            }

            $result['upstream_status'] = $responsecode;
            $resource = $response;

            if ($responsecode < 200 || $responsecode >= 300 || ($resource->resourceType ?? null) !== 'ServiceRequest' || empty($resource->id)) {
                $result['status']     = 'Upstream Error';
                $result['episode_id'] = $patient->EPISODE_ID ?? null;
                $result['resource_type'] = 'ServiceRequest';
                $result['message']    = substr($resource->issue[0]->details->text ?? 'Pengiriman ServiceRequest gagal. HTTP ' . $responsecode, 0, 150);
                
                $batchResults[] = $result;
                continue;
            }

            $saved = $this->resourceLogModel->saveResource($patient, $body, $resource, $responsecode, env('CI_ENVIRONMENT'),'1');

            $result['status']          = $saved ? 'Success'                                           : 'Log Failed';
            $result['message']         = $saved ? 'ServiceRequest berhasil dikirim dan log tersimpan.': 'ServiceRequest sudah dibuat, tetapi log gagal disimpan. Periksa sebelum mengirim ulang.';
            $result['upstream_status'] = $responsecode;
            $result['episode_id']      = $patient->EPISODE_ID ?? null;
            $result['resource_type']   = $resource->resourceType;
            $result['satusehat_id']    = $resource->id;

            $batchResults[] = $result;
        }

        return $this->response->setJSON(['results' => $batchResults,]);
    }
}

