<?php

namespace App\Modules\Additional\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Welcomepage extends BaseController
{
    public function index(): ResponseInterface
    {
        $session = session();
        $userid = $session->get('user_id');
        if (! is_string($userid) || $userid === '') {
            return redirect()->to(site_url('auth/login'));
        }

        $name = $session->get('nama');
        $accountName = is_string($name) && $name !== '' ? $name : $userid;

        return $this->response->setHeader('Cache-Control', 'no-store')->setBody(
            view('template/dashboard-light-aside', [
                'documentTitle' => 'Selamat datang',
                'accountName'   => $accountName,
                'contents'      => view('App\Modules\Additional\Views\v_Welcomepage', compact('accountName')),
            ])
        );
    }
}

