<?php

namespace App\Controllers\Restapi\Satusehat\Eoc;

use App\Controllers\BaseController;
use App\Libraries\SatusehatClient;
use App\Models\Satusehat\EocModel;
use CodeIgniter\HTTP\ResponseInterface;

class GetEoc extends BaseController
{
    private EocModel $EocModel;
    private SatusehatClient $satusehatClient;

    public function __construct()
    {
        $this->EocModel = new EocModel();
        $this->satusehatClient = new SatusehatClient();
    }

    public function EocANC(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');

        $resultmodels = $this->EocModel->dataanc(env('CI_ENVIRONMENT'));

        if ($resultmodels === []) {
            return $this->response->setJSON([
                'message' => 'Tidak ada pasien yang perlu diproses.',
                'results' => [],
            ]);
        }

        $batchResults = [];
        foreach ($resultmodels as $patient) {
            $result = [];

            $response = $this->satusehatClient->get('EpisodeOfCare', [
                'patient' => $patient->SATUSEHAT_ID,
                'type'    => 'ANC',
                'status'  => 'active',
            ]);

            $responsecode = $response->getStatusCode();
            if ($responsecode === 429) {
                $this->setRateLimitResult($response, $result);
                $result['ihs_id'] = $patient->SATUSEHAT_ID ?? null;
                $result['resource_type'] = 'EpisodeOfCare';
                $result['satusehat_id'] = null;
                $batchResults[] = $result;
                break;
            }

            $response     = json_decode($response->getBody());
            $entries      = $response->entry ?? [];

            if (env('DEBUG', false) === true) {
                return $this->response->setJSON($response);
            }

            if ($responsecode !== 200 || ($response->resourceType ?? null) !== 'Bundle' || !is_array($entries)) {
                $result['status']          = 'Upstream Error';
                $result['message']         = 'Pencarian EpisodeOfCare gagal atau respons tidak valid. HTTP ' . $responsecode . '.';
                $result['upstream_status'] = $responsecode;
                $result['ihs_id']          = $patient->SATUSEHAT_ID ?? null;
                $result['resource_type']   = 'EpisodeOfCare';
                $result['satusehat_id']    = null;

                $batchResults[] = $result;
                continue;
            }

            if ($entries === []) {
                $result['status']          = 'Not Found';
                $result['message']         = 'EpisodeOfCare ANC aktif tidak ditemukan.';
                $result['upstream_status'] = $responsecode;
                $result['ihs_id']          = $patient->SATUSEHAT_ID ?? null;
                $result['resource_type']   = 'EpisodeOfCare';
                $result['satusehat_id']    = null;

                $batchResults[] = $result;
                continue;
            }

            foreach ($entries as $entry) {
                $result   = [];
                $resource = $entry->resource ?? null;
                $types    = [];

                $result['status']          = 'Invalid Response';
                $result['message']         = 'Resource EpisodeOfCare tidak sesuai pencarian.';
                $result['upstream_status'] = $responsecode;
                $result['ihs_id']          = $patient->SATUSEHAT_ID ?? null;
                $result['resource_type']   = 'EpisodeOfCare';
                $result['satusehat_id']    = $resource->id ?? null;

                foreach ($resource->type ?? [] as $type) {
                    foreach ($type->coding ?? [] as $coding) {
                        $types[] = $coding->code ?? '';
                    }
                }

                if (($resource->resourceType ?? null) === 'EpisodeOfCare' && is_string($resource->id ?? null) && preg_match('/\A[A-Za-z0-9.-]{1,64}\z/', $resource->id) && ($resource->status ?? null) === 'active' && ($resource->patient->reference ?? null) === 'Patient/' . $patient->SATUSEHAT_ID && in_array('ANC', $types, true)) {
                    $saved = $this->EocModel->saveEoc($patient->IBU_PASIEN_ID, $resource->id, 'active', 'ANC', env('CI_ENVIRONMENT'));
                    $result['status'] = $saved ? 'Success' : 'Log Failed';
                    $result['message'] = $saved ? 'EpisodeOfCare ANC aktif berhasil disimpan.' : 'EpisodeOfCare gagal disimpan.';
                }

                $batchResults[] = $result;
            }
        }

        return $this->response->setJSON(['results' => $batchResults,]);
        
    }
}

