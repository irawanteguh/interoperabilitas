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

        if (is_string($token) && $token !== '' && hash_equals('Bearer ' . $token, $request->getHeaderLine('Authorization'))) {
            return null;
        }

        return Services::response()
            ->setHeader('Cache-Control', 'no-store')
            ->setHeader('WWW-Authenticate', 'Bearer')
            ->setStatusCode(401)
            ->setJSON(['message' => 'Token layanan SATUSEHAT tidak valid.']);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
