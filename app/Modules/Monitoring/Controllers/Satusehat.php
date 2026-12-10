<?php

namespace App\Modules\Monitoring\Controllers;

use App\Controllers\BaseController;
use App\Libraries\SatusehatRequestMetrics;
use App\Modules\Monitoring\Models\ModelSatusehat;
use CodeIgniter\HTTP\ResponseInterface;
use DateTimeImmutable;
use DateTimeZone;
use Throwable;

class Satusehat extends BaseController
{
    public function index(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $tables = ModelSatusehat::TABLES;
        $environment = 'production';
        $format = $this->request->getGet('format');
        if ($format === 'traffic' || $format === 'records') {
            return $this->activity($format, $environment);
        }

        if ($format === 'json') {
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

    private function activity(string $format, string $environment): ResponseInterface
    {
        $now = time();
        $minute = intdiv($now, 60) * 60;
        $start = $minute - 29 * 60;

        if ($format === 'traffic') {
            $traffic = SatusehatRequestMetrics::summarize($environment, $start, $now);
            $rows = [];
            for ($time = $start; $time <= $minute; $time += 60) {
                $rows[] = ['time' => $time * 1000] + ($traffic['minutes'][$time] ?? ['hits' => 0, 'fhir429' => 0, 'oauth429' => 0]);
            }

            return $this->response->setJSON([
                'rows' => $rows,
                'available' => $traffic['available'],
                'rollingHits' => $traffic['rollingHits'],
            ]);
        }

        $jakarta = new DateTimeZone('Asia/Jakarta');
        $first = (new DateTimeImmutable('@' . $start))->setTimezone($jakarta);
        $end = $first->modify('+30 minutes');
        $records = (new ModelSatusehat())->recordsPerMinute($environment, $first->format('Y-m-d H:i:s'), $end->format('Y-m-d H:i:s'));
        $rows = [];
        if ($records['sources'] > 0) {
            for ($time = $first; $time < $end; $time = $time->modify('+1 minute')) {
                $rows[] = [
                    'time' => $time->getTimestamp() * 1000,
                    'records' => $records['minutes'][$time->format('Y-m-d H:i')] ?? 0,
                ];
            }
        }

        return $this->response->setJSON(['rows' => $rows, 'unavailable' => $records['unavailable']]);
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
