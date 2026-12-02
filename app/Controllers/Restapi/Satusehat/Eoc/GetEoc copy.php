<?php

namespace App\Controllers\Restapi\Satusehat\Eoc;

use App\Controllers\BaseController;
use App\Libraries\SatusehatClient;
use App\Models\Satusehat\EocModel;
use CodeIgniter\HTTP\ResponseInterface;

class GetEoc extends BaseController
{
    private EocModel $eocModel;
    private SatusehatClient $satusehatClient;

    public function __construct()
    {
        $this->eocModel = new EocModel();
        $this->satusehatClient = new SatusehatClient();
    }

    public function EocANC(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $environment = env('CI_ENVIRONMENT');
        $patients = $this->eocModel->dataanc($environment);
        if ($patients === []) {
            return $this->response->setJSON([
                'message' => 'Tidak ada pasien ANC yang perlu diproses.',
                'results' => [],
            ]);
        }

        $batchResults = [];
        foreach ($patients as $patient) {
            $result = [];
            $result['status'] = 'Invalid Response';
            $result['message'] = 'Respons EpisodeOfCare tidak valid.';
            $result['upstream_status'] = null;
            $result['pasien_id'] = $patient->IBU_PASIEN_ID;
            $result['resource_type'] = 'EpisodeOfCare';
            $result['satusehat_id'] = null;

            $response = $this->satusehatClient->get('EpisodeOfCare', [
                'patient' => $patient->SATUSEHAT_ID,
                'type' => 'ANC',
                'status' => 'active',
            ]);
            $status = $response->getStatusCode();
            $bundle = json_decode($response->getBody());
            $result['upstream_status'] = $status;
            if (env('DEBUG', false) === true) {
                return $this->response->setJSON($bundle);
            }
            if ($status !== 200) {
                $result['status'] = 'Upstream Error';
                $result['message'] = 'Pencarian EpisodeOfCare gagal dengan HTTP ' . $status . '.';
                $batchResults[] = $result;
                continue;
            }
            $entries = $bundle->entry ?? [];
            if (($bundle->resourceType ?? null) !== 'Bundle' || !is_array($entries)) {
                $batchResults[] = $result;
                continue;
            }
            if ($entries === []) {
                $result['status'] = 'Not Found';
                $result['message'] = 'EpisodeOfCare ANC aktif tidak ditemukan.';
                $batchResults[] = $result;
                continue;
            }

            foreach ($entries as $entry) {
                $result = [];
                $resource = $entry->resource ?? null;
                $result['status'] = 'Invalid Response';
                $result['message'] = 'Resource EpisodeOfCare tidak sesuai pencarian.';
                $result['upstream_status'] = $status;
                $result['pasien_id'] = $patient->IBU_PASIEN_ID;
                $result['resource_type'] = 'EpisodeOfCare';
                $result['satusehat_id'] = $resource->id ?? null;
                $types = [];
                foreach ($resource->type ?? [] as $type) {
                    foreach ($type->coding ?? [] as $coding) {
                        $types[] = $coding->code ?? '';
                    }
                }
                if (($resource->resourceType ?? null) === 'EpisodeOfCare'
                    && is_string($resource->id ?? null)
                    && preg_match('/\A[A-Za-z0-9.-]{1,64}\z/', $resource->id)
                    && ($resource->status ?? null) === 'active'
                    && ($resource->patient->reference ?? null) === 'Patient/' . $patient->SATUSEHAT_ID
                    && in_array('ANC', $types, true)) {
                    $saved = $this->eocModel->saveEoc($patient->IBU_PASIEN_ID, $resource->id, 'active', 'ANC', $environment);
                    $result['status'] = $saved ? 'Success' : 'Log Failed';
                    $result['message'] = $saved ? 'EpisodeOfCare ANC aktif berhasil disimpan.' : 'EpisodeOfCare gagal disimpan.';
                }
                $batchResults[] = $result;
            }
        }

        return $this->response->setJSON(['results' => $batchResults]);
    }
}
