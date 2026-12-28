<?php

namespace App\Controllers\Restapi\Satusehat\Patient;

use App\Controllers\BaseController;
use App\Libraries\SatusehatClient;
use App\Libraries\SatusehatSandboxFixtures;
use App\Models\Satusehat\PatientModel;
use CodeIgniter\HTTP\ResponseInterface;

class GetPatient extends BaseController
{
    private PatientModel $patientModel;
    private string $environment;
    private bool $isDevelopment;
    private SatusehatClient $satusehatClient;

    public function __construct()
    {
        $this->patientModel = new PatientModel();
        $this->environment = env('CI_ENVIRONMENT');
        $this->isDevelopment = $this->environment === 'development';
        $this->satusehatClient = new SatusehatClient();
    }

    public function PatientByNIK(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $resultmodels = $this->patientModel->datapasien();

        return $this->processBatch($resultmodels, 'Tidak ada pasien yang perlu diproses.');
    }

    public function PatientByNIKNotFound(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $resultmodels = $this->patientModel->getdatapasiennotfound();

        return $this->processBatch($resultmodels, 'Tidak ada pasien yang perlu dicari ulang.');
    }

    public function PatientByNIKRI(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $resultmodels = $this->patientModel->datapasienrawatinap($this->environment);

        return $this->processBatch($resultmodels, 'Tidak ada pasien rawat inap yang perlu dipetakan.');
    }

    private function processBatch(array $resultmodels, string $emptyMessage): ResponseInterface
    {
        if ($resultmodels === []) {
            return $this->response->setJSON([
                'message' => $emptyMessage,
                'results' => [],
            ]);
        }

        $batchResults = [];
        foreach ($resultmodels as $patient) {
            $result = [];

            if ($this->isDevelopment) {
                $nikpatient = SatusehatSandboxFixtures::getRandomPatient()['nik'];
            } else {
                $nikpatient = $patient->NO_IDENTITAS ?? '';
            }

            $result['status']          = 'Invalid Response';
            $result['message']         = 'Respons SATUSEHAT tidak valid.';
            $result['upstream_status'] = null;
            $result['no_identitas']    = is_string($nikpatient) ? $nikpatient: null;
            $result['patient_name']    = $patient->NAMA ?? null;
            $result['satusehat_id']    = null;
            
            if (! is_string($nikpatient) || ! preg_match('/\A[0-9]{16}\z/', $nikpatient)) {
                $result['status']          = 'Invalid NIK';
                $result['message']         = 'NIK pasien harus berisi 16 digit.';

                $batchResults[]    = $result;
                continue;
            }
            
            $response = $this->satusehatClient->getPatientId($nikpatient);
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
            
            if (($body->resourceType ?? null) !== 'Bundle' || ! is_array($response) || ($total !== null && (! is_int($total) || $total < 0))) {
                $result['status']          = 'Invalid Response';
                $result['message']         = 'Respons SATUSEHAT tidak valid.';
                
                $batchResults[] = $result;
                continue;
            }
            
            $resource = $response[0]->resource ?? null;
            if ($total > 1 || count($response) > 1) {
                $latestResource = null;
                $latestUpdated = null;
                $complete = $total === null || $total === count($response);
                foreach ($body->link ?? [] as $link) {
                    if (($link->relation ?? null) === 'next') {
                        $complete = false;
                    }
                }

                foreach ($response as $entry) {
                    $candidate = $entry->resource ?? null;
                    $lastUpdated = $candidate->meta->lastUpdated ?? null;
                    if (($candidate->resourceType ?? null) !== 'Patient' || ! is_string($lastUpdated) || trim($lastUpdated) === '') {
                        $complete = false;
                        break;
                    }

                    try {
                        $updated = new \DateTimeImmutable($lastUpdated);
                    } catch (\Exception $exception) {
                        $complete = false;
                        break;
                    }

                    if ($latestUpdated === null || $updated > $latestUpdated) {
                        $latestResource = $candidate;
                        $latestUpdated = $updated;
                    }
                }

                $resource = $complete ? $latestResource : null;
            }

            if (($total > 1 || count($response) > 1) && $resource === null) {
                $result['status']          = 'Duplicate';
                $result['message']         = 'Hasil pencarian belum lengkap atau waktu pembaruan pasien tidak valid.';

                $batchResults[] = $result;
                continue;
            }

            $id = $resource->id ?? null;
            
            
            if ($response === [] && ($total === null || $total === 0)) {
                $result['status']  = 'Not Found';
                $result['message'] = 'Pasien tidak ditemukan di SATUSEHAT.';
            } else if (($resource->resourceType ?? null) === 'Patient' && is_string($id) && preg_match('/\A[A-Za-z0-9.-]{1,64}\z/', $id) && $total !== 0) {
                $result['status']       = 'Found';
                $result['message']      = 'Pasien ditemukan di SATUSEHAT.';
                $result['satusehat_id'] = $id;
            }

            if (! $this->isDevelopment && in_array($result['status'], ['Found', 'Not Found'], true)) {
                $saved = $this->patientModel->updatedatapatient($patient->PASIEN_ID, [
                    'SATUSEHAT_ID' => $result['status'] === 'Not Found' ? 'NOT FOUND' : $id,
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
