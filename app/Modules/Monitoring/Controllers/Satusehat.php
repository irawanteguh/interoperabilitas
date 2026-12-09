<?php

namespace App\Modules\Monitoring\Controllers;

use App\Controllers\BaseController;
use App\Modules\Monitoring\Models\ModelSatusehat;
use CodeIgniter\HTTP\ResponseInterface;
use Throwable;

class Satusehat extends BaseController
{
    public function index(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $tables = ModelSatusehat::TABLES;
        $environment = 'production';
        if ($this->request->getGet('format') === 'json') {
            $resource = $this->request->getGet('resource') ?? 'Encounter';
            if (! is_string($resource) || ! isset($tables[$resource])) {
                return $this->response->setStatusCode(404)->setJSON(['message' => 'Tabel log SATUSEHAT tidak ditemukan.']);
            }

            return $this->data($resource, $environment);
        }

        $scriptName = $this->request->getServer('SCRIPT_NAME');
        $assetRoot = is_string($scriptName) && preg_match('~\A/(?!/)[^?#]*index\.php\z~', $scriptName)
            ? rtrim(dirname($scriptName), '/') . '/'
            : base_url();
        $assetUrl = static fn (string $path): string => $assetRoot . $path;

        return $this->response->setBody(view('template/dashboard-light-blank', [
            'documentTitle' => 'Monitoring SATUSEHAT',
            'assetUrl' => $assetUrl,
            'pageStyles' => ['assets/css/root/geometric-banner.css', 'assets/css/monitoring/dashboard.css'],
            'contents' => view('App\Modules\Monitoring\Views\v_Satusehat', compact('tables', 'environment', 'assetUrl')),
        ]));
    }

    private function data(string $resource, string $environment): ResponseInterface
    {
        try {
            $rows = (new ModelSatusehat())->summary($resource, $environment);
        } catch (Throwable $exception) {
            log_message('error', 'Monitoring SATUSEHAT untuk {resource}: {message}', [
                'resource' => $resource,
                'message' => $exception->getMessage(),
            ]);
            return $this->response->setStatusCode(503)->setJSON(['message' => 'Rekap tabel belum dapat dimuat.']);
        }

        return $this->response->setJSON(['rows' => $rows]);
    }
}
