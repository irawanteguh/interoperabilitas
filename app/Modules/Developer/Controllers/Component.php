<?php

namespace App\Modules\Developer\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Component extends BaseController
{
    public function index(): ResponseInterface
    {
        return $this->response->setHeader('Cache-Control', 'no-store')->setBody(
            view('template/dashboard-light-aside', [
                'documentTitle' => 'Contoh komponen',
                'contents' => view('App\Modules\Developer\Views\v_Component'),
            ])
        );
    }
}
