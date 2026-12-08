<?php

namespace App\Controllers\Restapi\Satusehat\Recovery;

use App\Controllers\BaseController;
use App\Libraries\SatusehatClient;
use App\Models\Satusehat\RecoveryModel;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Satusehat;

final class PostConditionRecovery extends BaseController
{
    private const TARGET_STATUS = 'entered-in-error';
    private const VERIFICATION_SYSTEM = 'http://terminology.hl7.org/CodeSystem/condition-ver-status';

    private RecoveryModel $recoveryModel;
    private SatusehatClient $satusehatClient;
    private string $environment;

    public function __construct(?RecoveryModel $recoveryModel = null, ?SatusehatClient $satusehatClient = null)
    {
        $this->recoveryModel = $recoveryModel ?? new RecoveryModel();
        $this->environment = env('SATUSEHAT_CONDITION_RECOVERY_ENVIRONMENT', env('CI_ENVIRONMENT'));
        $this->satusehatClient = $satusehatClient ?? new SatusehatClient(new Satusehat($this->environment));
    }

    public function recover(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $resultmodels = $this->recoveryModel->conditions($this->environment);

        if ($resultmodels === []) {
            return $this->response->setJSON([
                'message' => 'Tidak ada log Condition aktif berstatus Success yang cocok secara unik untuk environment ' . $this->environment . '.',
                'environment' => $this->environment,
                'results' => [],
            ]);
        }

        $batchResults = [];

        foreach ($resultmodels as $listdata) {
            $result = [];
            $body   = [];

            $result['episode_id']      = $listdata->EPISODE_ID;
            $result['resource_type']   = 'Condition';
            $result['resource_id']     = $listdata->RESOURCE_ID;
            $result['satusehat_id']    = null;
            $result['upstream_status'] = null;
            $resourceId = $listdata->RESOURCE_ID;

            if (! is_string($resourceId) || ! preg_match('~\A[A-Za-z0-9][A-Za-z0-9.-]{0,63}\z~', $resourceId)) {
                $result['status']  = 'Check Failed';
                $result['message'] = 'RESOURCE_ID pada log Condition tidak valid.';
                $batchResults[] = $result;
                continue;
            }

            $path = 'Condition/' . $resourceId;
            $response = $this->satusehatClient->get($path);
            $responsecode = $response->getStatusCode();
            $resource = json_decode($response->getBody());

            if ($responsecode === 429) {
                $this->setRateLimitResult($response, $result);
                $batchResults[] = $result;
                break;
            }

            $result['upstream_status'] = $responsecode;

            if ($responsecode !== 200 || ($resource->resourceType ?? null) !== 'Condition' || ($resource->id ?? null) !== $resourceId) {
                $result['status']  = 'Upstream Error';
                $result['message'] = 'Condition tidak tersedia atau ID-nya tidak dapat diverifikasi. HTTP ' . $responsecode . '.';
                $batchResults[] = $result;
                continue;
            }

            $result['satusehat_id'] = $resource->id;

            if (! $this->isEnteredInError($resource)) {
                $body = (array) $resource;

                if (isset($body['abatementDateTime']) || isset($body['abatementAge']) || isset($body['abatementPeriod']) || isset($body['abatementRange']) || isset($body['abatementString']) || isset($body['_abatementDateTime']) || isset($body['_abatementString'])) {
                    $result['status']  = 'Check Failed';
                    $result['message'] = 'Condition memiliki abatement dan perlu ditinjau sebelum status verifikasi diubah.';
                    $batchResults[] = $result;
                    continue;
                }

                unset($body['clinicalStatus']);
                $body['verificationStatus'] = [
                    'coding' => [
                        [
                            'system' => self::VERIFICATION_SYSTEM,
                            'code'   => self::TARGET_STATUS,
                        ],
                    ],
                ];

                $response = $this->satusehatClient->put($path, $body);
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

                if ($responsecode < 200 || $responsecode >= 300 || ($resource->resourceType ?? null) !== 'Condition' || ($resource->id ?? null) !== $resourceId || ! $this->isEnteredInError($resource)) {
                    $result['status']  = 'Upstream Error';
                    $result['message'] = 'Perubahan status Condition belum terkonfirmasi. HTTP ' . $responsecode . '.';
                    $batchResults[] = $result;
                    continue;
                }
            }

            $saved = $this->recoveryModel->markConditionEnteredInError($resourceId, $this->environment);
            $result['status']  = $saved ? 'Success' : 'Log Failed';
            $result['message'] = $saved ? 'Condition berstatus entered-in-error dan log sudah dinonaktifkan.' : 'Condition berstatus entered-in-error, tetapi log gagal diperbarui.';
            $batchResults[] = $result;
        }

        return $this->response->setJSON([
            'results' => $batchResults,
        ]);
    }

    private function isEnteredInError(object $resource): bool
    {
        $codings = $resource->verificationStatus->coding ?? [];

        foreach (is_array($codings) ? $codings : [] as $coding) {
            if (($coding->system ?? null) === self::VERIFICATION_SYSTEM && ($coding->code ?? null) === self::TARGET_STATUS && ! isset($resource->clinicalStatus)) {
                return true;
            }
        }

        return false;
    }
}
