<?php

namespace App\Controllers\Restapi\Satusehat\Recovery;

use App\Controllers\BaseController;
use App\Libraries\SatusehatClient;
use App\Models\Satusehat\RecoveryModel;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Satusehat;

final class PostObservationRecovery extends BaseController
{
    private const TARGET_STATUS = 'entered-in-error';

    private RecoveryModel $recoveryModel;
    private SatusehatClient $satusehatClient;
    private string $environment;

    public function __construct(?RecoveryModel $recoveryModel = null, ?SatusehatClient $satusehatClient = null)
    {
        $this->recoveryModel = $recoveryModel ?? new RecoveryModel();
        $this->environment = env('SATUSEHAT_OBSERVATION_RECOVERY_ENVIRONMENT', env('CI_ENVIRONMENT'));
        $this->satusehatClient = $satusehatClient ?? new SatusehatClient(new Satusehat($this->environment));
    }

    public function recover(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $resultmodels = $this->recoveryModel->observations($this->environment);

        if ($resultmodels === []) {
            return $this->response->setJSON([
                'message' => 'Tidak ada log Observation aktif berstatus Success yang cocok secara unik untuk environment ' . $this->environment . '.',
                'environment' => $this->environment,
                'results' => [],
            ]);
        }

        $batchResults = [];

        foreach ($resultmodels as $listdata) {
            $result = [];
            $body   = [];

            $result['episode_id']      = $listdata->EPISODE_ID;
            $result['resource_type']   = 'Observation';
            $result['resource_id']     = $listdata->RESOURCE_ID;
            $result['satusehat_id']    = null;
            $result['upstream_status'] = null;
            $resourceId = $listdata->RESOURCE_ID;

            if (! is_string($resourceId) || ! preg_match('~\A[A-Za-z0-9][A-Za-z0-9.-]{0,63}\z~', $resourceId)) {
                $result['status']  = 'Check Failed';
                $result['message'] = 'RESOURCE_ID pada log Observation tidak valid.';
                $batchResults[] = $result;
                continue;
            }

            $path = 'Observation/' . $resourceId;
            $response = $this->satusehatClient->get($path);
            $responsecode = $response->getStatusCode();
            $resource = json_decode($response->getBody());

            if ($responsecode === 429) {
                $this->setRateLimitResult($response, $result);
                $batchResults[] = $result;
                break;
            }

            $result['upstream_status'] = $responsecode;
            $status = $resource->status ?? null;

            if ($responsecode !== 200 || ($resource->resourceType ?? null) !== 'Observation' || ($resource->id ?? null) !== $resourceId || ! is_string($status) || $status === '') {
                $result['status']  = 'Upstream Error';
                $result['message'] = 'Observation tidak tersedia atau ID dan statusnya tidak dapat diverifikasi. HTTP ' . $responsecode . '.';
                $batchResults[] = $result;
                continue;
            }

            $result['satusehat_id'] = $resource->id;

            if ($status !== self::TARGET_STATUS) {
                $body[] = [
                    'op'    => 'replace',
                    'path'  => '/status',
                    'value' => self::TARGET_STATUS,
                ];

                $response = $this->satusehatClient->patch($path, $body);
                $responsecode = $response->getStatusCode();
                $resource = json_decode($response->getBody());

                if ($responsecode === 429) {
                    $this->setRateLimitResult($response, $result);
                    $batchResults[] = $result;
                    break;
                }

                $result['upstream_status'] = $responsecode;

                if (env('DEBUG', false) === true) {
                    return $this->response->setJSON($resource);
                }

                if ($responsecode < 200 || $responsecode >= 300 || ($resource->resourceType ?? null) !== 'Observation' || ($resource->id ?? null) !== $resourceId || ($resource->status ?? null) !== self::TARGET_STATUS) {
                    $result['status']  = 'Upstream Error';
                    $result['message'] = 'Perubahan status Observation belum terkonfirmasi. HTTP ' . $responsecode . '.';
                    $batchResults[] = $result;
                    continue;
                }
            }

            $saved = $this->recoveryModel->markObservationEnteredInError($listdata, $this->environment);
            $result['status']  = $saved ? 'Success' : 'Log Failed';
            $result['message'] = $saved ? 'Observation berstatus entered-in-error dan log sudah dinonaktifkan.' : 'Observation berstatus entered-in-error, tetapi log gagal diperbarui.';
            $batchResults[] = $result;
        }

        return $this->response->setJSON([
            'results' => $batchResults,
        ]);
    }
}
