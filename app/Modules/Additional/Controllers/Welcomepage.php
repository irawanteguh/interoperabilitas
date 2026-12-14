<?php

namespace App\Modules\Additional\Controllers;

use App\Controllers\BaseController;
use App\Libraries\HmvcSession;
use CodeIgniter\HTTP\ResponseInterface;

class Welcomepage extends BaseController
{
    public function index(): ResponseInterface
    {
        $accountName = HmvcSession::accountName();

        return $this->response->setHeader('Cache-Control', 'no-store')->setBody(
            view('template/dashboard-light-aside', [
                'documentTitle' => 'Selamat datang',
                'accountName'   => $accountName,
                'contents'      => view('App\Modules\Additional\Views\v_Welcomepage', compact('accountName')),
            ])
        );
    }
}

