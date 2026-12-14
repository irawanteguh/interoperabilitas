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
    public function updateCatalog(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $rules = [
            'modules_id'        => 'required|max_length[100]',
            'modules_name'      => 'required|max_length[100]',
            'modules_header_id' => 'permit_empty|max_length[100]',
            'parent'            => 'required|in_list[C,Y,N]',
            'package'           => 'permit_empty|max_length[100]|regex_match[/^[a-zA-Z0-9_-]+$/]',
            'def_controller'    => 'permit_empty|max_length[100]|regex_match[/^[a-zA-Z0-9_-]+$/]',
            'icon'              => 'permit_empty|max_length[200]|regex_match[/^[a-zA-Z0-9 _-]+$/]',
            'urut'              => 'required|integer|greater_than_equal_to[0]',
            'aktif'             => 'required|in_list[0,1]',
        ];
        $input = $this->request->getPost(array_keys($rules));
        if (! $this->validateData($input, $rules)) {
            return $this->response->setStatusCode(422)->setJSON([
                'responCode' => '02', 'responHead' => 'error',
                'responDesc' => 'Periksa kembali isian modul.',
                'errors' => $this->validator->getErrors(), 'csrf' => csrf_hash(),
            ]);
        }

        $records = $this->md->getDatacatalog('001', 'SATUSEHAT');
        $parents = [];
        foreach ($records as $record) {
            $row = array_change_key_case($record, CASE_LOWER);
            $parents[(string) $row['modules_id']] = (string) ($row['modules_header_id'] ?? '');
        }
        $id = $input['modules_id'];
        $parent = $input['modules_header_id'] ?? '';
        $visited = [$id => true];
        if (! array_key_exists($id, $parents)) {
            return $this->response->setStatusCode(404)->setJSON(['responDesc' => 'Modul tidak ditemukan.', 'csrf' => csrf_hash()]);
        }
        while ($parent !== '') {
            if (isset($visited[$parent]) || ! array_key_exists($parent, $parents)) {
                return $this->response->setStatusCode(422)->setJSON(['responDesc' => 'Induk tidak valid atau membentuk siklus.', 'csrf' => csrf_hash()]);
            }
            $visited[$parent] = true;
            $parent = $parents[$parent];
        }
        $data = [];
        foreach (array_keys($rules) as $key) {
            if ($key !== 'modules_id') {
                $data[strtoupper($key)] = $input[$key] === '' ? null : $input[$key];
            }
        }
        $saved = $this->md->updateCatalog($id, $data);
        return $this->response->setStatusCode($saved ? 200 : 500)->setJSON([
            'responCode' => $saved ? '00' : '02',
            'responHead' => $saved ? 'success' : 'error',
            'responDesc' => $saved ? 'Modul berhasil diperbarui.' : 'Modul gagal diperbarui.',
            'responResult' => [], 'csrf' => csrf_hash(),
        ]);
    }
}
