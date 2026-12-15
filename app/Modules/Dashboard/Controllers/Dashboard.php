<?php

namespace App\Modules\Dashboard\Controllers;

use App\Controllers\BaseController;
use App\Modules\Dashboard\Models\ModelDashboard;
use CodeIgniter\HTTP\ResponseInterface;

class Dashboard extends BaseController
{
    private ModelDashboard $md;

    public function __construct()
    {
        $this->md = new ModelDashboard();
    }

    public function index(): ResponseInterface
    {
        return $this->response->setHeader('Cache-Control', 'no-store')->setBody(
            view('template/dashboard-light-aside', [
                'contents' => view('App\Modules\Dashboard\Views\v_Dashboard'),
            ])
        );
    }

    public function getDataPatientMapping(): ResponseInterface
    {
        $result = $this->md->getDataPatientMapping();
        return $this->response->setHeader('Cache-Control', 'no-store')->setJSON([
            'responCode' => $result ? '00' : '01',
            'responHead' => $result ? 'success' : 'info',
            'responDesc' => $result ? 'Data Ditemukan' : 'Data Tidak Ditemukan',
            'responResult' => $result,
        ]);
    }

    public function getDataEncounter(): ResponseInterface
    {
        $result = $this->md->getDataEncounter();
        return $this->response->setHeader('Cache-Control', 'no-store')->setJSON([
            'responCode' => $result ? '00' : '01',
            'responHead' => $result ? 'success' : 'info',
            'responDesc' => $result ? 'Data Ditemukan' : 'Data Tidak Ditemukan',
            'responResult' => $result,
        ]);
    }
}
