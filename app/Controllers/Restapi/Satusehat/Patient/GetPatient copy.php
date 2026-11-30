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

        if (! $this->isDevelopment) {
            $this->patientModel    = new PatientMappingModel();
            $this->satusehatClient = new SatusehatClient();
        }
    }

    public function PatientByNIK(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');

        if ($this->isDevelopment) {
            $patient                   = SatusehatSandboxFixtures::getRandomPatient();
            $result                    = [];
            $result['status']          = 'simulated';
            $result['message']         = 'Simulasi pasien uji dengan NIK berakhiran ' . substr($patient['nik'], -4) . '.';
            $result['upstream_status'] = null;

            return $this->response->setJSON([
                'message' => 'Mode Development.',
                'results' => [$result],
            ]);
        }

        $patients = $this->patientModel->datapasien();

        if ($patients === []) {
            return $this->response->setJSON([
                'message' => 'Tidak ada pasien yang perlu diproses.',
                'results' => [],
            ]);
        }

        $batchResults = [];
        foreach ($patients as $patient) {
            $result                    = [];
            $result['upstream_status'] = null;
            $nik                       = $patient->NO_IDENTITAS ?? '';
            
            if (! is_string($nik) || ! preg_match('/\A[0-9]{16}\z/', $nik)) {
                $result['status']  = 'invalid_nik';
                $result['message'] = 'NIK pasien harus berisi 16 digit.';
                $batchResults[]    = $result;
                continue;
            }

            $response = $this->satusehatClient->getPatientId($nik);
            $status   = $response->getStatusCode();
            
            $result['upstream_status'] = $status;
            if ($status !== 200) {
                $result['status']  = 'upstream_error';
                $result['message'] = 'Pencarian pasien gagal dengan HTTP ' . $status . '.';
                $batchResults[]    = $result;
                continue;
            }

            $bundle  = json_decode($response->getBody());
            $entries = $bundle->entry ?? [];
            
            if (($bundle->resourceType ?? null) !== 'Bundle' || ! is_array($entries)) {
                $result['status'] = 'invalid_response';
                $result['message'] = 'Respons pencarian SATUSEHAT tidak valid.';
                $batchResults[] = $result;
                continue;
            }

            if (count($entries) > 1 || ($bundle->total ?? 0) > 1) {
                $result['status'] = 'ambiguous';
                $result['message'] = 'Ditemukan lebih dari satu hasil pencarian.';
                $batchResults[] = $result;
                continue;
            }

            $resource = $entries[0]->resource ?? null;
            $satusehatId = $resource->id ?? null;
            $notFound = $entries === [] && ($bundle->total ?? 0) === 0;
            if (! $notFound && (($resource->resourceType ?? null) !== 'Patient' || ! is_string($satusehatId) || $satusehatId === '')) {
                $result['status'] = 'invalid_response';
                $result['message'] = 'Respons pencarian SATUSEHAT tidak berisi ID pasien.';
                $batchResults[] = $result;
                continue;
            }

            $saved = $this->patientModel->updatedatapatient($patient->PASIEN_ID, [
                'SATUSEHAT_ID' => $notFound ? 'NOT FOUND' : $satusehatId,
            ]);

            if (! $saved) {
                $result['status'] = 'update_failed';
                $result['message'] = 'Hasil pencarian gagal disimpan.';
                $batchResults[] = $result;
                continue;
            }

            $result['status'] = $notFound ? 'not_found' : 'updated';
            $result['message'] = $notFound
                ? 'Pasien tidak ditemukan di SATUSEHAT.'
                : 'ID SATUSEHAT berhasil disimpan.';
            $batchResults[] = $result;
        }

        return $this->response->setJSON([
            'message' => 'Pemrosesan daftar pasien selesai.',
            'results' => $batchResults,
        ]);
    }
}
