<?php

namespace App\Modules\Developer\Controllers;

use App\Controllers\BaseController;
use App\Modules\Developer\Models\ModelModules;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\HTTP\ResponseInterface;
use RuntimeException;

class Modules extends BaseController
{
    private ModelModules $md;

    public function __construct()
    {
        $this->md = new ModelModules();
    }

    private function searchTerm(): string
    {
        $input = $this->request->getGet('q');
        return is_string($input) ? mb_substr(trim($input), 0, 100) : '';
    }

    public function index(): ResponseInterface
    {
        $userid = session()->get('user_id');
        if (! is_string($userid) || $userid === '') {
            return redirect()->to(site_url('auth/login'));
        }
        $search = $this->searchTerm();
        return $this->response->setHeader('Cache-Control', 'no-store')->setBody(
            view('template/dashboard-light-aside', [
                'documentTitle' => 'Developer · Modules',
                'contents' => view('App\Modules\Developer\Views\v_Modules', compact('search')),
            ])
        );
    }

    public function getData(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $userid = session()->get('user_id');
        if (! is_string($userid) || $userid === '') {
            return $this->catalogError(401, 'Sesi berakhir. Silakan masuk kembali.');
        }

        $search = $this->searchTerm();
        try {
            $modules = $this->md->getDatacatalog('001', 'SATUSEHAT');
        } catch (DatabaseException | RuntimeException $exception) {
            log_message('warning', 'Katalog modul Developer tidak dapat dimuat.');
            return $this->catalogError(503, 'Katalog modul sedang tidak tersedia. Silakan coba lagi.');
        }

        [$items, $children] = $this->buildCatalog($modules, $search);
        if ($items !== []) {
            $json['responCode'] = '00';
            $json['responHead'] = 'success';
            $json['responDesc'] = 'Data Ditemukan';
            $json['responResult'] = view('App\Modules\Developer\Views\v_Modules', compact('items', 'children') + ['dataOnly' => true]);
        } else {
            $json['responCode'] = '01';
            $json['responHead'] = 'info';
            $json['responDesc'] = 'Data Tidak Ditemukan';
            $json['responResult'] = [];
        }

        return $this->response->setJSON($json);
    }

    private function catalogError(int $status, string $message): ResponseInterface
    {
        return $this->response->setStatusCode($status)->setJSON([
            'responCode' => '02',
            'responHead' => 'error',
            'responDesc' => $message,
            'responResult' => [],
        ]);
    }

    private function buildCatalog(array $modules, string $search): array
    {
        $items = [];
        $routes = service('routes')->getRoutes('GET', false);
        foreach ($modules as $row) {
            $module = array_change_key_case($row, CASE_LOWER);
            $id = trim((string) ($module['modules_id'] ?? ''));
            $name = trim((string) ($module['modules_name'] ?? ''));
            $route = strtolower(trim(trim((string) ($module['package'] ?? ''), ' /') . '/' . trim((string) ($module['def_controller'] ?? ''), ' /'), '/'));
            if ($id === '' || isset($items[$id])) {
                continue;
            }

            $items[$id] = [
                'id' => $id,
                'name' => $name,
                'icon' => trim((string) ($module['icon'] ?? '')),
                'route' => $route,
                'type' => strtoupper(trim((string) ($module['parent'] ?? ''))),
                'parentId' => trim((string) ($module['modules_header_id'] ?? '')),
                'active' => trim((string) ($module['aktif'] ?? '')) === '1',
                'url' => (preg_match('~^[a-z0-9_-]+(?:/[a-z0-9_-]+)*$~D', $route) && isset($routes[$route])) ? site_url($route) : '',
            ];
        }

        $visible = [];
        foreach ($items as $id => $item) {
            if ($search !== '' && mb_stripos($item['id'] . ' ' . $item['name'] . ' ' . $item['route'], $search) === false) {
                continue;
            }

            while (isset($items[$id]) && ! isset($visible[$id])) {
                $visible[$id] = true;
                $id = $items[$id]['parentId'];
            }
        }
        $items = array_intersect_key($items, $visible);

        $children = [];
        foreach ($items as $item) {
            $parentId = isset($items[$item['parentId']]) ? $item['parentId'] : '';
            $children[$parentId][] = $item['id'];
        }

        return [$items, $children];
    }
}
