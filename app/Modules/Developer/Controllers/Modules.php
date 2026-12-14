<?php

namespace App\Modules\Developer\Controllers;

use App\Controllers\BaseController;
use App\Modules\Developer\Models\ModelModules;
use CodeIgniter\HTTP\ResponseInterface;

class Modules extends BaseController
{
    private ModelModules $md;

    public function __construct()
    {
        $this->md = new ModelModules();
    }

    public function index(): ResponseInterface
    {
        return $this->response->setHeader('Cache-Control', 'no-store')->setBody(
            view('template/dashboard-light-aside', [
                'documentTitle' => 'Developer · Modules',
                'contents' => view('App\Modules\Developer\Views\v_Modules'),
            ])
        );
    }

    public function getDatacatalog(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');

        $result = $this->md->getDatacatalog('001', 'SATUSEHAT');

        if (! empty($result)) {
            $json['responCode'] = '00';
            $json['responHead'] = 'success';
            $json['responDesc'] = 'Data Ditemukan';
            $json['responResult'] = $result;
        } else {
            $json['responCode'] = '01';
            $json['responHead'] = 'info';
            $json['responDesc'] = 'Data Tidak Ditemukan';
            $json['responResult'] = [];
        }

        return $this->response->setJSON($json);
    }
}
