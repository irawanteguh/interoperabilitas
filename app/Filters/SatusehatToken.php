<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

class SatusehatToken implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $token = env('SATUSEHAT_TOKEN');
        $authorization = trim($request->getHeaderLine('Authorization'));
        $providedToken = '';
        if (preg_match('/\ABearer\s+(\S+)\z/i', $authorization, $matches)) {
            $providedToken = $matches[1];
        }

        if (is_string($token) && trim($token) !== '' && hash_equals(trim($token), $providedToken)) {
            return null;
        }

        return Services::response()
            ->setHeader('Cache-Control', 'no-store')
            ->setHeader('WWW-Authenticate', 'Bearer')
            ->setStatusCode(401)
            ->setJSON(['message' => $authorization === ''
                ? 'Header Authorization belum diterima. Gunakan Bearer Token di Postman.'
                : 'Token layanan SATUSEHAT tidak cocok. Gunakan nilai SATUSEHAT_TOKEN dari .env.']);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
