<?php

namespace App\Controllers\Restapi\Satusehat\Patient;

use App\Controllers\BaseController;
use App\Models\Satusehat\PatientMappingModel;
use CodeIgniter\HTTP\ResponseInterface;

class GetPatient extends BaseController
{
    private bool $isDevelopment;
    private PatientMappingModel $patientModel;

    public function __construct()
    {
        $this->isDevelopment = env('CI_ENVIRONMENT') === 'development';

        if (! $this->isDevelopment) {
            $this->patientModel = new PatientMappingModel();
        }
    }

    public function PatientByNIK(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');

        $resultmodels = $this->isDevelopment ? [] : $this->patientModel->datapasien();

        if ($resultmodels === []) {
            return $this->response->setJSON([
                'message' => 'Tidak ada pasien yang perlu diproses.',
                'results' => [],
            ]);
        }

        return $this->response->setJSON([
            'message' => 'Data pasien tersedia. Pemrosesan belum dijalankan.',
            'results' => [],
        ]);
    }
}
