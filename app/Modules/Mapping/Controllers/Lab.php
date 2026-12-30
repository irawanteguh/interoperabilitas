<?php

namespace App\Modules\Mapping\Controllers;

use App\Controllers\BaseController;
use App\Libraries\HmvcSession;
use App\Modules\Mapping\Models\ModelLab;
use CodeIgniter\HTTP\ResponseInterface;

class Lab extends BaseController
{
    private ModelLab $md;

    public function __construct()
    {
        $this->md = new ModelLab();
    }

    public function index(): ResponseInterface
    {
        return $this->response->setHeader('Cache-Control', 'no-store')->setBody(view('template/dashboard-light-aside', [
            'contents' => view('App\Modules\Mapping\Views\v_Lab'),
            'toolbarPath' => APPPATH . 'Modules/Mapping/Toolbar/Lab.php',
        ]));
    }

    public function getDatalab(): ResponseInterface
    {
        $result = $this->md->getDatalab();
        return $this->response->setHeader('Cache-Control', 'no-store')->setJSON([
            'responCode' => $result === [] ? '01' : '00',
            'responHead' => $result === [] ? 'info' : 'success',
            'responDesc' => $result === [] ? 'Data Tidak Ditemukan' : 'Data Ditemukan',
            'responResult' => $result,
            'csrf' => csrf_hash(),
        ]);
    }

    public function getDatamaster(): ResponseInterface
    {
        $master = $this->request->getGet('master');
        $search = $this->request->getGet('q') ?? '';
        if (! in_array($master, ['layanan', 'loinc', 'snomed'], true) || ! is_string($search) || strlen($search) > 200) {
            return $this->response->setStatusCode(422)->setJSON(['responCode' => '02', 'responHead' => 'error', 'responDesc' => 'Pencarian master tidak valid.', 'responResult' => []]);
        }
        $result = $this->md->getDatamaster($master, trim($search));
        return $this->response->setHeader('Cache-Control', 'no-store')->setJSON([
            'responCode' => $result === [] ? '01' : '00',
            'responHead' => $result === [] ? 'info' : 'success',
            'responDesc' => $result === [] ? 'Data Tidak Ditemukan' : 'Data Ditemukan',
            'responResult' => array_slice($result, 0, 50),
            'csrf' => csrf_hash(),
        ]);
    }

    public function createSnomed(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $code = $this->request->getPost('code');
        $display = $this->request->getPost('display');
        $status = 200;
        $result = [];
        $message = 'Master SNOMED berhasil ditambahkan.';
        if (! is_string($code) || ! preg_match('/^[0-9]{6,18}$/D', trim($code)) || ! is_string($display) || trim($display) === '' || strlen(trim($display)) > 4000) {
            $status = 422;
            $message = 'Isi kode SNOMED 6–18 digit dan nama resmi konsep (maksimal 4.000 byte).';
        } else {
            try {
                $result = [$this->md->createSnomed(trim($code), trim($display), (string) HmvcSession::userId())];
            } catch (\DomainException $exception) {
                $status = 409;
                $message = $exception->getMessage();
            } catch (\Throwable $exception) {
                $status = 500;
                $message = 'Penyimpanan belum terkonfirmasi. Cari kembali kode sebelum mencoba ulang.';
                log_message('error', 'Tambah master SNOMED gagal: ' . get_class($exception));
            }
        }
        return $this->response->setStatusCode($status)->setJSON([
            'responCode' => $status === 200 ? '00' : '02',
            'responHead' => $status === 200 ? 'success' : 'error',
            'responDesc' => $message,
            'responResult' => $result,
            'csrf' => csrf_hash(),
        ]);
    }

    public function save(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $reply = function (int $status, string $message): ResponseInterface {
            return $this->response->setStatusCode($status)->setJSON([
                'responCode' => $status === 200 ? '00' : '02',
                'responHead' => $status === 200 ? 'success' : 'error',
                'responDesc' => $message,
                'responResult' => [],
                'csrf' => csrf_hash(),
            ]);
        };
        $data = [];
        foreach (['LAYAN_ID', 'TEST_ID', 'LOINC_ID', 'TYPE_ID', 'COLLECTION_ID', 'AKTIF'] as $field) {
            $value = $this->request->getPost($field);
            if (! is_string($value) || strlen(trim($value)) > 15 || ($field !== 'TEST_ID' && trim($value) === '')) {
                return $reply(422, 'Isi kode mapping dengan benar (maksimal 15 karakter).');
            }
            $data[$field] = trim($value);
        }
        if (! in_array($data['AKTIF'], ['0', '1'], true) || ! $this->md->validReferences($data)) {
            return $reply(422, 'Periksa status serta kode layanan, ID lokal LOINC dan kode SNOMED aktif.');
        }
        try {
            $saved = $this->md->saveMapping($data, HmvcSession::userId());
        } catch (\DomainException $exception) {
            return $reply(409, $exception->getMessage());
        } catch (\Throwable $exception) {
            log_message('error', 'Penyimpanan mapping lab gagal: ' . get_class($exception));
            return $reply(500, 'Mapping belum berhasil disimpan. Muat ulang daftar sebelum mencoba kembali.');
        }
        return $reply($saved ? 200 : 500, $saved ? 'Mapping laboratorium berhasil disimpan.' : 'Mapping gagal disimpan.');
    }
}

