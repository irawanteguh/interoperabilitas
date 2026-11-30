<?php

namespace App\Controllers\Restapi\Satusehat\Patient;

use App\Controllers\BaseController;
use App\Models\Satusehat\PatientMappingModel;
use CodeIgniter\HTTP\ResponseInterface;

class GetPatient extends BaseController
{
    private PatientMappingModel $patientModel;

    public function __construct()
    {
        $this->patientModel = new PatientMappingModel();
    }

    public function PatientByNIK(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $resultmodels = $this->patientModel->datapasien();

        if ($resultmodels === []) {
            return $this->response->setJSON([
                'message' => 'Tidak ada pasien yang perlu diproses.',
                'results' => [],
            ]);
        }

        $batchResults = [];
        foreach ($resultmodels as $patient) {
            $result = [];

            $nikpatient = $this->isDevelopment ? $patient['nik']: ($patient->NO_IDENTITAS ?? '');

            if (! is_string($nikpatient) || ! preg_match('/\A[0-9]{16}\z/', $nikpatient)) {
                $result['status']          = 'Invalid NIK';
                $result['message']         = 'NIK pasien harus berisi 16 digit.';
                $result['upstream_status'] = null;
                $result['no_identitas']    = $nikpatient;

                $batchResults[]    = $result;
                continue;
            }

            $response = $this->satusehatClient->getPatientId($nikpatient);
            $bundle  = json_decode($response->getBody());
            $entries = $bundle->entry ?? [];

            if ($response->getStatusCode() !== 200) {
                $result['status']          = 'Upstream Error';
                $result['message']         = 'Pencarian gagal dengan HTTP ' . $response->getStatusCode() . '.';
                $result['upstream_status'] = $response->getStatusCode();
                $result['no_identitas']    = $nikpatient;

                $batchResults[] = $result;
                continue;
            }

            if (count($entries) > 1 || ($bundle->total ?? 0) > 1) {
                $result['status']          = 'Duplicate';
                $result['message']         = 'Ditemukan lebih dari satu hasil pencarian.';
                $result['upstream_status'] = $response->getStatusCode();
                $result['no_identitas']    = $nikpatient;

                $batchResults[] = $result;
                continue;
            }

            $resource    = $entries[0]->resource ?? null;
            $satusehatId = $resource->id ?? null;
            $notFound    = $entries === [] && ($bundle->total ?? 0) === 0;

            

            $batchResults[] = $result;
        }

        return $this->response->setJSON(['results' => $batchResults]);
    }
}
