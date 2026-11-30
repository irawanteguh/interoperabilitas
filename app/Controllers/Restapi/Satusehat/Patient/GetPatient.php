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
            $nik = $patient->NO_IDENTITAS ?? '';
            $validNik = is_string($nik) && preg_match('/\A[0-9]{16}\z/', $nik) === 1;

            $result['status'] = $validNik ? 'ready' : 'invalid_nik';
            $result['message'] = $validNik ? 'Data pasien siap diproses.' : 'NIK pasien harus berisi 16 digit.';
            $result['upstream_status'] = null;
            $result['no_identitas'] = $validNik ? $nik : null;
            $batchResults[] = $result;
        }

        return $this->response->setJSON(['results' => $batchResults]);
    }
}
