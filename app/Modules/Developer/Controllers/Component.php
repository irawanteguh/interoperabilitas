<?php

namespace App\Modules\Developer\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Component extends BaseController
{
    public function index(): ResponseInterface
    {
        $userid = session()->get('user_id');
        if (! is_string($userid) || $userid === '') {
            return redirect()->to(site_url('auth/login'));
        }

        return $this->response->setHeader('Cache-Control', 'no-store')->setBody(
            view('template/dashboard-light-aside', [
                'documentTitle' => 'Contoh komponen',
                'toolbarPath' => dirname(__DIR__) . '/toolbar/component.php',
                'contents' => view('App\Modules\Developer\Views\v_Component'),
            ])
        );
    }
}
