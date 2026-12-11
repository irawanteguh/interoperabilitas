<?php

namespace App\Modules\Auth\Controllers;

use App\Controllers\BaseController;
use App\Modules\Auth\Models\ModelAuth;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\HTTP\ResponseInterface;
use RuntimeException;

class Auth extends BaseController
{
    public function login(): ResponseInterface
    {
        return $this->renderLogin();
    }

    public function authenticate(): ResponseInterface
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        $username = is_string($username) ? trim($username) : '';

        if ($username === '' || ! is_string($password) || $password === '') {
            return $this->renderLogin($username, 'Isi nama pengguna dan kata sandi.', 422);
        }

        try {
            $model = new ModelAuth();
            $account = $model->login($username, $password);
            $profile = $account === null ? null : $model->datasession($account->USER_ID);
        } catch (DatabaseException | RuntimeException $exception) {
            return $this->renderLogin($username, 'Layanan login sedang tidak tersedia. Silakan coba lagi.', 503);
        }

        if ($profile === null) {
            return $this->renderLogin($username, 'Nama pengguna atau kata sandi salah.', 401);
        }

        $session = session();
        $session->regenerate(true);
        $session->set([
            'user_id' => $profile->USER_ID,
            'nama' => $profile->NAMA,
            'dokter_id' => $profile->DOKTER_ID,
        ]);

        return $this->response->setHeader('Cache-Control', 'no-store')
            ->setStatusCode(303)
            ->setHeader('Location', site_url('additional/welcomepage'));
    }

    private function renderLogin(string $username = '', string $error = '', int $status = 200): ResponseInterface
    {
        return $this->response->setHeader('Cache-Control', 'no-store')->setStatusCode($status)->setBody(
            view('template/dashboard-light-blank', [
                'contents' => view('App\Modules\Auth\Views\v_Auth', compact('username', 'error')),
            ])
        );
    }
}
