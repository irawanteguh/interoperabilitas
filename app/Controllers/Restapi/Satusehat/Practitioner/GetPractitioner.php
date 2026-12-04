<?php

namespace App\Controllers\Restapi\Satusehat\Practitioner;

use App\Controllers\BaseController;
use App\Libraries\SatusehatClient;
use App\Libraries\SatusehatSandboxFixtures;
use App\Models\Satusehat\PractitionerModel;
use CodeIgniter\HTTP\ResponseInterface;

class GetPractitioner extends BaseController
{
    private PractitionerModel $PractitionerModel;
    private bool $isDevelopment;
    private SatusehatClient $satusehatClient;

    public function __construct()
    {
        $this->PractitionerModel = new PractitionerModel();
        $this->isDevelopment     = env('CI_ENVIRONMENT') === 'development';
        $this->satusehatClient   = new SatusehatClient();
    }

    public function PractitionerByNIK(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $resultmodels = $this->PractitionerModel->datapratitioner();

        if ($resultmodels === []) {
            return $this->response->setJSON([
                'message' => 'Tidak ada Nakes yang perlu diproses.',
                'results' => [],
            ]);
        }

        $batchResults = [];
        foreach ($resultmodels as $practitioner) {
            $result = [];

            if ($this->isDevelopment) {
                $nikpractitioner = SatusehatSandboxFixtures::getRandomPractitioner()['nik'];
            } else {
                $nikpractitioner = $practitioner->NO_KTP ?? '';
            }

            $result['status']          = 'Invalid Response';
            $result['message']         = 'Respons SATUSEHAT tidak valid.';
            $result['upstream_status'] = null;
            $result['NO_KTP']          = is_string($nikpractitioner) ? $nikpractitioner: null;
            $result['patient_name']    = $practitioner->NAMA ?? null;
            $result['satusehat_id']    = null;
            
            if (! is_string($nikpractitioner) || ! preg_match('/\A[0-9]{16}\z/', $nikpractitioner)) {
                $result['status']          = 'Invalid NIK';
                $result['message']         = 'NIK pasien harus berisi 16 digit.';

                $batchResults[]    = $result;
                continue;
            }
            
            $response = $this->satusehatClient->getPractitionerId($nikpractitioner);
            $status   = $response->getStatusCode();
            if ($status === 429) {
                $this->setRateLimitResult($response, $result);
                $batchResults[] = $result;
                break;
            }

            $body     = json_decode($response->getBody());
            $total    = $body->total ?? null;
            $response = $body->entry ?? [];
            
            $result['upstream_status'] = $status;
            
            if (env('DEBUG', false) === true) {
                return $this->response->setJSON($response);
            }

            if ($status !== 200) {
                $result['status']          = 'Upstream Error';
                $result['message']         = 'Pencarian gagal dengan HTTP ' . $status . '.';

                $batchResults[] = $result;
                continue;
            }
            
            if (($body->resourceType ?? null) !== 'Bundle' || ! is_array($response)
                || ($total !== null && (! is_int($total) || $total < 0))) {
                $result['status']          = 'Invalid Response';
                $result['message']         = 'Respons SATUSEHAT tidak valid.';
                
                $batchResults[] = $result;
                continue;
            }
            
            if ($total > 1 || count($response) > 1) {
                $result['status']          = 'Duplicate';
                $result['message']         = 'Ditemukan lebih dari satu hasil pencarian.';

                $batchResults[] = $result;
                continue;
            }

            $resource = $response[0]->resource ?? null;
            $id = $resource->id ?? null;
            
            
            if ($response === [] && ($total === null || $total === 0)) {
                $result['status']  = 'Not Found';
                $result['message'] = 'Tenaga Kesehatan tidak ditemukan di SATUSEHAT.';
            } else if (($resource->resourceType ?? null) === 'Practitioner' && is_string($id) && preg_match('/\A[A-Za-z0-9.-]{1,64}\z/', $id) && $total !== 0) {
                $result['status']       = 'Found';
                $result['message']      = 'Tenaga Kesehatan ditemukan di SATUSEHAT.';
                $result['satusehat_id'] = $id;
            }

            if (! $this->isDevelopment && in_array($result['status'], ['Found', 'Not Found'], true)) {
            
                $saved = $this->PractitionerModel->updatedatapratitioner($practitioner->USER_ID, [
                    'IHS_ID' => $result['status'] === 'Not Found' ? 'NOT FOUND' : $id,
                ]);

                if (! $saved) {
                    $result['status'] = 'Update Failed';
                    $result['message'] = 'Hasil pencarian gagal disimpan ke database.';
                }
            }

            $batchResults[] = $result;
        }
        

        return $this->response->setJSON(['results' => $batchResults]);
    }
}
