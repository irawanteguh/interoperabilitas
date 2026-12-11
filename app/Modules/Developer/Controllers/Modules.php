<?php

namespace App\Modules\Developer\Controllers;

use App\Controllers\BaseController;
use App\Models\Modelrouting;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\HTTP\ResponseInterface;
use RuntimeException;

class Modules extends BaseController
{
    public function index(): ResponseInterface
    {
        $userid = session()->get('user_id');
        if (! is_string($userid) || $userid === '') {
            return redirect()->to(site_url('auth/login'));
        }

        $input = $this->request->getGet('q');
        $search = is_string($input) ? mb_substr(trim($input), 0, 100) : '';
        $modules = [];
        $loadFailed = false;
        try {
            $modules = (new Modelrouting())->catalog($userid);
        } catch (DatabaseException | RuntimeException $exception) {
            $loadFailed = true;
            log_message('warning', 'Katalog modul Developer tidak dapat dimuat.');
        }

        $items = [];
        $routes = service('routes')->getRoutes('GET', false);
        foreach ($modules as $module) {
            $id = trim((string) ($module['modules_id'] ?? ''));
            $name = trim((string) ($module['modules_name'] ?? ''));
            $route = strtolower(trim(trim((string) ($module['package'] ?? ''), ' /') . '/' . trim((string) ($module['def_controller'] ?? ''), ' /'), '/'));
            if ($id === '' || isset($items[$id])) {
                continue;
            }

            $items[$id] = [
                'id' => $id,
                'name' => $name,
                'route' => $route,
                'type' => strtoupper(trim((string) ($module['parent'] ?? ''))),
                'parentId' => trim((string) ($module['modules_header_id'] ?? '')),
                'order' => (int) ($module['urut'] ?? 0),
                'url' => ($route !== '' && isset($routes[$route])) ? site_url($route) : '',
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

        return $this->response->setHeader('Cache-Control', 'no-store')->setStatusCode($loadFailed ? 503 : 200)->setBody(
            view('template/dashboard-light-aside', [
                'documentTitle' => 'Developer · Modules',
                'contents' => view('App\Modules\Developer\Views\v_Modules', compact('items', 'search', 'loadFailed')),
            ])
        );
    }
}
