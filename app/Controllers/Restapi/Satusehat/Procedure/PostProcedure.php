<?php

namespace App\Controllers\Restapi\Satusehat\Procedure;

use App\Controllers\BaseController;
use App\Libraries\SatusehatClient;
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
    private bool $isDevelopment;
    private string $organizationId;

    public function __construct()
    {
        $this->procedureModel = new ProcedureModel();
        $this->resourceLogModel = new ResourceLogModel();
        $this->satusehatClient = new SatusehatClient();
        $this->isDevelopment = env('CI_ENVIRONMENT') === 'development';
        $this->organizationId = (new Satusehat())->organizationId;
    }

    public function ProcedureRAD(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');

        $environment = env('CI_ENVIRONMENT');
        $resultmodels = $this->procedureModel->prosedurradiologi($environment);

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
                $data['performer']['id']      = $patient->PRACTITIONERRADID;
                $data['performer']['name']    = $patient->PRACTITIONERRADNAME;
            } else {
                $data['patient']['id']        = SatusehatSandboxFixtures::getRandomPatient()['ihs'];
                $data['patient']['mr']        = '123456';
                $data['patient']['name']      = $patient->PATIENTNAME;
                $data['performer']['id']      = SatusehatSandboxFixtures::getRandomPractitioner()['ihs'];
                $data['performer']['name']    = $patient->PRACTITIONERRADNAME;
            }

            $body['resourceType'] = 'Procedure';
            $body['identifier'] = [
                [
                    'system' => 'http://sys-ids.kemkes.go.id/procedure/' . $this->organizationId,
                    'value' => $patient->TRANS_CO . '-' . $patient->TEST_ID,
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
                        'code' => $patient->ICD9CODE,
                        'display' => $patient->ICD9DISPLAY,
                    ],
                ],
            ];
            $body['subject'] = [
                'reference' => 'Patient/' . $data['patient']['id'],
                'display' => $data['patient']['name'],
            ];
            $body['encounter'] = [
                'reference' => 'Encounter/' . $patient->RESOURCE_ID,
            ];
            $body['performedPeriod'] = [
                'start' => $patient->PERFORMEDSTART,
                'end' => $patient->PERFORMEDEND,
            ];
            $body['performer'] = [
                [
                    'actor' => [
                        'reference' => 'Practitioner/' . $data['performer']['id'],
                        'display' => $data['performer']['name'],
                    ],
                ],
            ];

            $response = $this->satusehatClient->post('Procedure', $body);
            $responsecode = $response->getStatusCode();
            if ($responsecode === 429) {
                $retryAfter = $response->getHeaderLine('Retry-After');
                $waitSeconds = ctype_digit($retryAfter) ? (int) $retryAfter : max(0, (strtotime($retryAfter) ?: time()) - time());
                $waitSeconds = max(60, $waitSeconds);
                $this->response->setHeader('Retry-After', (string) $waitSeconds);
                $result['status'] = 'Rate Limited';
                $result['message'] = 'Batas request tercapai. Batch dihentikan, tunggu ' . $waitSeconds . ' detik.';
                $result['upstream_status'] = 429;
                $result['episode_id'] = $patient->EPISODE_ID;
                $result['resource_type'] = 'Procedure';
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

            if ($responsecode < 200 || $responsecode >= 300 || ($resource->resourceType ?? null) !== 'Procedure' || empty($resource->id)) {
                $result['status']     = 'Upstream Error';
                $result['episode_id'] = $patient->EPISODE_ID ?? null;
                $result['resource_type'] = 'Procedure';
                $result['message']    = substr($resource->issue[0]->details->text ?? 'Pengiriman Procedure gagal. HTTP ' . $responsecode, 0, 150);
                
                $batchResults[] = $result;
                continue;
            }

            $saved = $this->resourceLogModel->saveResource($patient, $body, $resource, $responsecode, env('CI_ENVIRONMENT'),'1');

            $result['status']          = $saved ? 'Success'                                           : 'Log Failed';
            $result['message']         = $saved ? 'Procedure berhasil dikirim dan log tersimpan.': 'Procedure sudah dibuat, tetapi log gagal disimpan. Periksa sebelum mengirim ulang.';
            $result['upstream_status'] = $responsecode;
            $result['episode_id']      = $patient->EPISODE_ID ?? null;
            $result['resource_type']   = $resource->resourceType;
            $result['satusehat_id']    = $resource->id;

            $batchResults[] = $result;
        }

        return $this->response->setJSON(['results' => $batchResults]);
    }
}

