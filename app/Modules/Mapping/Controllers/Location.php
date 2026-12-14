<?php

namespace App\Modules\Mapping\Controllers;

use App\Controllers\BaseController;
use App\Libraries\SatusehatClient;
use App\Modules\Mapping\Models\ModelLocation;
use CodeIgniter\HTTP\ResponseInterface;

class Location extends BaseController
{
    private ModelLocation $md;

    public function __construct()
    {
        $this->md = new ModelLocation();
    }

    public function index(): ResponseInterface
    {
        return $this->response->setHeader('Cache-Control', 'no-store')->setBody(
            view('template/dashboard-light-aside', [
                'contents' => view('App\Modules\Mapping\Views\v_Location'),
            ])
        );
    }

    public function getDatalocation(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $result = $this->md->getDatalocation();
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

    public function resource(): ResponseInterface
    {
        $id = $this->request->getGet('id');
        if (! is_string($id) || ! preg_match('/^[A-Za-z0-9.-]{1,64}$/D', $id) || ! $this->md->matchesLocation($id)) {
            return $this->response->setStatusCode(404)->setJSON(['responDesc' => 'Lokasi tidak ditemukan.']);
        }
        $response = (new SatusehatClient())->get('Location/' . $id);
        $resource = json_decode($response->getBody(), true);


        if ($response->getStatusCode() !== 200 || ($resource['resourceType'] ?? '') !== 'Location' || ($resource['id'] ?? '') !== $id) {
            return $this->response->setStatusCode(502)->setJSON(['responDesc' => 'Data Location tidak dapat dimuat dari SATUSEHAT.']);
        }
        return $this->response->setHeader('Cache-Control', 'no-store')->setJSON([
            'resource' => $resource, 'root' => (new \Config\Satusehat())->organizationId,
            'environment' => env('CI_ENVIRONMENT', 'production'),
        ]);
    }

    public function updateLocation(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $input = $this->request->getPost();
        $reply = function (int $status, string $message): ResponseInterface {
            return $this->response->setStatusCode($status)->setJSON([
                'responCode' => $status === 200 ? '00' : '02',
                'responHead' => $status === 200 ? 'success' : 'error',
                'responDesc' => $message, 'responResult' => [], 'csrf' => csrf_hash(),
            ]);
        };
        if (! $this->validateData($input, ['id' => 'required|regex_match[/^[a-zA-Z0-9.-]{1,64}$/]', 'name' => 'required|max_length[500]', 'description' => 'permit_empty|max_length[500]', 'status' => 'required|in_list[active,inactive,suspended]'])) {
            return $reply(422, 'Periksa ID, nama, deskripsi, dan status lokasi.');
        }

        $id = $input['id'];
        if (! $this->md->matchesLocation($id)) {
            return $reply(409, 'ID Location harus terhubung dengan satu lokasi lokal.');
        }
        $client = new SatusehatClient();
        $path = 'Location/' . $id;
        $remote = $client->get($path);
        $resource = json_decode($remote->getBody(), true);
        if ($remote->getStatusCode() !== 200 || ($resource['id'] ?? '') !== $id || ($resource['resourceType'] ?? '') !== 'Location') {
            return $reply(502, 'Location tidak dapat dibaca dari SATUSEHAT. HTTP ' . $remote->getStatusCode());
        }
        if (($resource['meta']['versionId'] ?? '') !== ($input['version'] ?? '')) {
            return $reply(409, 'Location sudah berubah. Buka kembali form untuk memuat versi terbaru.');
        }
        $root = (new \Config\Satusehat())->organizationId;
        $records = [];
        foreach ($this->md->getDatalocation() as $row) {
            $row = array_change_key_case($row, CASE_UPPER);
            $records[] = [
                'id' => $row['SATUSEHAT_ID'], 'partOf' => ['reference' => $row['PARTOF']],
                'identifier' => [['system' => 'http://sys-ids.kemkes.go.id/location/' . $root, 'value' => $row['VALUE']]],
            ];
        }
        $originalParent = basename($resource['partOf']['reference'] ?? '');
        if ($originalParent !== '' && ! in_array($originalParent, array_column($records, 'id'), true)) {
            $records[] = ['id' => $originalParent];
        }
        $organizations = [['id' => basename($resource['managingOrganization']['reference'] ?? '')]];
        try {
            $body = \App\Modules\Mapping\Libraries\LocationPayload::build($input, ['org_ihs' => $root], $records, $organizations, $resource);
        } catch (\InvalidArgumentException | \DomainException $exception) {
            return $reply(422, $exception->getMessage());
        }
        $remote = $client->put($path, $body);
        $resource = json_decode($remote->getBody(), true);
        if ($remote->getStatusCode() < 200 || $remote->getStatusCode() >= 300 || ($resource['id'] ?? '') !== $id || ($resource['resourceType'] ?? '') !== 'Location') {
            return $reply(502, 'Pembaruan Location belum terkonfirmasi. HTTP ' . $remote->getStatusCode());
        }
        try {
            $saved = $this->md->updateLocation($id, ['VALUE' => $input['code'], 'TYPE' => $input['type'], 'PARTOF' => basename($resource['partOf']['reference'] ?? '') ?: null, 'NAME' => $resource['name'], 'DESCRIPTION' => $resource['description'] ?? null, 'STATUS' => $resource['status']]);
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $exception) {
            $saved = false;
        }
        return $saved ? $reply(200, 'Location berhasil diperbarui.') : $reply(503, 'Location sudah sesuai di SATUSEHAT, tetapi penyimpanan lokal gagal.');
    }
}
