<?php

namespace App\Controllers\Restapi\Satusehat\Patient;

use App\Controllers\BaseController;
use App\Libraries\SatusehatClient;
use App\Libraries\SatusehatSandboxFixtures;
use App\Models\Satusehat\PatientMappingModel;
use CodeIgniter\HTTP\ResponseInterface;

class GetPatient extends BaseController
{
    private bool $isDevelopment;
    private PatientMappingModel $patientModel;
    private SatusehatClient $satusehatClient;

    public function __construct()
    {
        $this->isDevelopment = env('CI_ENVIRONMENT') === 'development';
        $this->satusehatClient = new SatusehatClient();

        if (! $this->isDevelopment) {
            $this->patientModel = new PatientMappingModel();
        }
    }

    public function PatientByNIK(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $resultmodels = $this->isDevelopment ? SatusehatSandboxFixtures::getPatients() : $this->patientModel->datapasien();

        $batchResults = [];
        foreach ($resultmodels as $patient) {
            $result = [];
            
            $nik = $this->isDevelopment ? $patient['nik']: ($patient->NO_IDENTITAS ?? '');
            
            $result['status']          = 'invalid_nik';
            $result['message']         = 'NIK pasien harus berisi 16 digit.';
            $result['upstream_status'] = null;
            $result['no_identitas']    = null;
            $result['satusehat_id']    = null;

            if (! is_string($nik) || ! preg_match('/\A[0-9]{16}\z/', $nik)) {
                $batchResults[] = $result;
                continue;
            }

            $result['no_identitas'] = '************' . substr($nik, -4);
            
            $response                  = $this->satusehatClient->getPatientId($nik);
            $result['upstream_status'] = $response->getStatusCode();

            if ($result['upstream_status'] !== 200) {
                $result['status'] = 'upstream_error';
                $result['message'] = 'Pencarian gagal dengan HTTP ' . $result['upstream_status'] . '.';
                $batchResults[] = $result;
                continue;
            }

            $bundle = json_decode($response->getBody());
            $entries = $bundle->entry ?? [];
            $resource = is_array($entries) ? ($entries[0]->resource ?? null) : null;
            $id = $resource->id ?? null;

            if (($bundle->resourceType ?? null) !== 'Bundle' || ! is_array($entries)) {
                $result['status'] = 'invalid_response';
                $result['message'] = 'Respons SATUSEHAT tidak valid.';
            } elseif (count($entries) > 1 || ($bundle->total ?? 0) > 1) {
                $result['status'] = 'ambiguous';
                $result['message'] = 'Ditemukan lebih dari satu hasil pencarian.';
            } elseif ($entries === [] && ($bundle->total ?? 0) === 0) {
                $result['status'] = 'not_found';
                $result['message'] = 'Pasien tidak ditemukan.';
            } elseif (($resource->resourceType ?? null) === 'Patient' && is_string($id) && $id !== '') {
                $result['status'] = 'found';
                $result['message'] = 'Pasien ditemukan.';
                $result['satusehat_id'] = strlen($id) > 4 ? '********' . substr($id, -4) : '********';
            } else {
                $result['status'] = 'invalid_response';
                $result['message'] = 'Respons SATUSEHAT tidak berisi ID pasien.';
            }

            $batchResults[] = $result;
        }

        return $this->response->setJSON(['results' => $batchResults]);
    }
}
