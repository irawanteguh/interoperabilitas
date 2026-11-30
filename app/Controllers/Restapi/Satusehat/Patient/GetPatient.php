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

        $resultmodels = $this->patientModel->datapasien();

        if ($resultmodels === []) {
            return $this->response->setJSON([
                'message' => 'Tidak ada pasien yang perlu diproses.',
                'results' => [],
            ]);
        }

        $batchResults = [];
        foreach ($resultmodels as $patient) {

            if($this->isDevelopment){
                $getrandompatient = SatusehatSandboxFixtures::getRandomPatient();
                $nikpatient = $getrandompatient['nik'];
            }else{
                $nikpatient = $patient->NO_IDENTITAS ?? '';
            }

            $result['no_identitas'] = '************' . substr($nikpatient, -4);
            $batchResults[] = $result;
        }

        return $this->response->setJSON(['results' => $batchResults]);

    }
}
