<?php

namespace App\Modules\Landingpage\Controllers;

use App\Controllers\BaseController;

class Landingpage extends BaseController
{
    public function index(): string
    {
        $scriptName = $this->request->getServer('SCRIPT_NAME');
        $assetRoot = base_url();
        $monitoringUrl = site_url('monitoring/satusehat');
        $loginUrl = site_url('auth/login');

        if (is_string($scriptName) && preg_match('~\A/(?!/)[^?#]*index\.php\z~', $scriptName)) {
            $assetRoot = rtrim(dirname($scriptName), '/') . '/';
            if (strpos($assetRoot, '/dataanalyst/interoperabilitas/public/') === 0) {
                $assetRoot = '/dataanalyst/interoperabilitas/';
            }
            $monitoringUrl = $assetRoot . 'monitoring/satusehat';
            $loginUrl = $assetRoot . 'auth/login';
        }

        return view('App\Modules\Landingpage\Views\v_Landingpage', compact('assetRoot', 'monitoringUrl', 'loginUrl'));
    }
}
