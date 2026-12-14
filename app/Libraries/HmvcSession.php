<?php

namespace App\Libraries;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

final class HmvcSession implements FilterInterface
{
    public static function userId(): ?string
    {
        $userid = session()->get('user_id');

        return is_string($userid) && $userid !== '' ? $userid : null;
    }

    public static function accountName(): string
    {
        $name = session()->get('nama');

        return is_string($name) && $name !== '' ? $name : (self::userId() ?? '');
    }

    public function before(RequestInterface $request, $arguments = null): ?ResponseInterface
    {
        if (self::userId() !== null) {
            return null;
        }

        if (($arguments[0] ?? '') === 'json') {
            return Services::response()->setHeader('Cache-Control', 'no-store')->setStatusCode(401)->setJSON([
                'responCode'   => '02',
                'responHead'   => 'error',
                'responDesc'   => 'Sesi berakhir. Silakan masuk kembali.',
                'responResult' => [],
            ]);
        }

        return redirect()->to(site_url('auth/login'));
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Respons controller diteruskan tanpa perubahan.
    }
}
