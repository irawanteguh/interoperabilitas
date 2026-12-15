<?php

namespace App\Modules\Mapping\Controllers;

use App\Controllers\BaseController;
use App\Libraries\SatusehatClient;
use App\Libraries\SatusehatResourceRecovery;
use App\Modules\Mapping\Libraries\LocationRoomPayload;
use App\Modules\Mapping\Models\ModelLocation;
use CodeIgniter\HTTP\ResponseInterface;

class Location extends BaseController
{
    private ModelLocation $md;
    private ?SatusehatClient $satusehatClient;

    public function __construct(?ModelLocation $md = null, ?SatusehatClient $satusehatClient = null)
    {
        $this->md = $md ?? new ModelLocation();
        $this->satusehatClient = $satusehatClient;
    }

    public function index(): ResponseInterface
    {
        return $this->response->setHeader('Cache-Control', 'no-store')->setBody(
            view('template/dashboard-light-aside', [
                'contents' => view('App\Modules\Mapping\Views\v_Location'),
                'toolbarPath' => APPPATH . 'Modules/Mapping/Toolbar/Location.php',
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

    public function getDataroom(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $result = $this->md->getDataroom();
        $root = (new \Config\Satusehat())->organizationId;
        return $this->response->setJSON([
            'responCode' => $result === [] ? '01' : '00',
            'responHead' => $result === [] ? 'info' : 'success',
            'responDesc' => $result === [] ? 'Tidak ada room yang belum terdaftar.' : 'Data Ditemukan',
            'responResult' => $result,
            'defaults' => LocationRoomPayload::defaults($root),
            'environment' => env('CI_ENVIRONMENT', 'production'),
        ]);
    }

    public function createRoom(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $reply = function (int $status, string $message, array $result = []): ResponseInterface {
            return $this->response->setStatusCode($status)->setJSON([
                'responCode' => $status === 200 ? '00' : '02',
                'responHead' => $status === 200 ? 'success' : 'error',
                'responDesc' => $message,
                'responResult' => $result,
                'csrf' => csrf_hash(),
            ]);
        };
        $input = $this->request->getPost();
        $roomId = $input['room_id'] ?? null;
        if (! is_string($roomId) || $roomId === '' || strlen($roomId) > 15) {
            return $reply(422, 'Pilih room rawat inap dari master.');
        }
        if (count($this->md->getDataroom($roomId)) !== 1) {
            return $reply(409, 'Room tidak tersedia atau sudah terdaftar. Muat ulang pilihan room.');
        }
        $root = (new \Config\Satusehat())->organizationId;
        $records = [];
        foreach ($this->md->getDatalocation() as $row) {
            $row = array_change_key_case($row, CASE_UPPER);
            $records[] = [
                'id' => $row['SATUSEHAT_ID'],
                'partOf' => ['reference' => $row['PARTOF']],
                'identifier' => [['system' => 'http://sys-ids.kemkes.go.id/location/' . $root, 'value' => $row['VALUE']]],
            ];
        }
        try {
            $body = LocationRoomPayload::build($roomId, $input, $root, $records);
        } catch (\InvalidArgumentException | \DomainException $exception) {
            return $reply(422, $exception->getMessage());
        }

        $client = $this->satusehatClient ?? new SatusehatClient();
        $recovery = new SatusehatResourceRecovery($client);
        try {
            [$response, $resource] = $recovery->findLocation($body);
            if ($response->getStatusCode() === 429) {
                $result = [];
                $this->setRateLimitResult($response, $result);
                return $reply(429, $result['message']);
            }
            if ($resource === null) {
                return $reply(502, 'Pemeriksaan Location belum lengkap atau tidak cocok. Pengiriman dibatalkan.');
            }
            if ($resource === []) {
                $response = $client->post('Location', $body);
                $responsecode = $response->getStatusCode();
                $resource = json_decode($response->getBody(), true);
                if ($responsecode === 429) {
                    $result = [];
                    $this->setRateLimitResult($response, $result);
                    return $reply(429, $result['message']);
                }
                $duplicate = false;
                $issues = $resource['issue'] ?? [];
                foreach (is_array($issues) ? $issues : [] as $issue) {
                    if (($issue['code'] ?? '') === 'duplicate') {
                        $duplicate = true;
                    }
                }
                if ($duplicate) {
                    [$response, $resource] = $recovery->findLocation($body);
                    $responsecode = $response->getStatusCode();
                    if ($responsecode === 429) {
                        $result = [];
                        $this->setRateLimitResult($response, $result);
                        return $reply(429, $result['message']);
                    }
                }
                if ($responsecode < 200 || $responsecode >= 300 || ($resource['resourceType'] ?? '') !== 'Location' || ! is_string($resource['id'] ?? null) || ! preg_match('~^[A-Za-z0-9.-]{1,64}$~D', $resource['id'])) {
                    return $reply(502, 'Pembuatan Location belum terkonfirmasi. HTTP ' . $responsecode . '. Periksa sebelum mencoba kembali.');
                }
            }
        } catch (\Throwable $exception) {
            log_message('error', 'Pembuatan Location Room gagal: ' . get_class($exception));
            return $reply(502, 'Layanan SATUSEHAT tidak dapat dikonfirmasi. Periksa sebelum mencoba kembali.');
        }

        try {
            $saved = $this->md->createRoomLocation([
                'LOKASI_ID' => '001',
                'VALUE' => $roomId,
                'NAME' => $resource['name'],
                'DESCRIPTION' => $resource['description'] ?? $body['description'],
                'TYPE' => $body['physicalType']['coding'][0]['code'],
                'AKTIF' => '1',
                'STATUS' => $resource['status'] ?? $body['status'],
                'PARTOF' => basename($resource['partOf']['reference'] ?? '') ?: null,
                'SATUSEHAT_ID' => $resource['id'],
            ]);
        } catch (\Throwable $exception) {
            $saved = false;
        }
        $result = ['satusehat_id' => $resource['id']];
        return $saved
            ? $reply(200, 'Location Room berhasil dibuat.', $result)
            : $reply(503, 'Location sudah tersedia di SATUSEHAT, tetapi penyimpanan lokal gagal. ID: ' . $resource['id'] . '. Periksa mapping sebelum mencoba kembali.', $result);
    }

    public function getDatalocationdetail(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $id = $this->request->getGet('id');
        if (! is_string($id) || ! preg_match('/^[A-Za-z0-9.-]{1,64}$/D', $id)) {
            return $this->response->setStatusCode(404)->setJSON(['responDesc' => 'Lokasi tidak ditemukan.']);
        }
        $result = $this->md->getDatalocationdetail($id);
        if (count($result) !== 1) {
            return $this->response->setStatusCode(404)->setJSON(['responDesc' => 'Location harus terhubung dengan satu lokasi lokal.']);
        }
        $row = array_change_key_case($result[0], CASE_UPPER);
        $root = (new \Config\Satusehat())->organizationId;
        return $this->response->setJSON([
            'responCode' => '00',
            'responHead' => 'success',
            'responDesc' => 'Data Ditemukan',
            'responResult' => $result,
            'version' => hash('sha256', json_encode($row)),
            'defaults' => LocationRoomPayload::defaults($root),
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
        $localRows = $this->md->getDatalocationdetail($id);
        if (count($localRows) !== 1) {
            return $reply(409, 'ID Location harus terhubung dengan satu lokasi lokal.');
        }
        $localRow = array_change_key_case($localRows[0], CASE_UPPER);
        $version = hash('sha256', json_encode($localRow));
        if (! is_string($input['version'] ?? null) || ! hash_equals($version, $input['version'])) {
            return $reply(409, 'Data lokasi lokal sudah berubah. Buka kembali form untuk memuat data terbaru.');
        }
        $client = $this->satusehatClient ?? new SatusehatClient();
        $path = 'Location/' . $id;
        $remote = $client->get($path);
        if ($remote->getStatusCode() === 429) {
            $result = [];
            $this->setRateLimitResult($remote, $result);
            return $reply(429, 'SATUSEHAT membatasi permintaan. Data belum diperbarui. Tunggu ' . $this->response->getHeaderLine('Retry-After') . ' detik sebelum mencoba kembali.');
        }
        $resource = json_decode($remote->getBody(), true);
        if ($remote->getStatusCode() !== 200 || ($resource['id'] ?? '') !== $id || ($resource['resourceType'] ?? '') !== 'Location') {
            return $reply(502, 'Location tidak dapat dibaca dari SATUSEHAT. HTTP ' . $remote->getStatusCode());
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
        if ($remote->getStatusCode() === 429) {
            $result = [];
            $this->setRateLimitResult($remote, $result);
            return $reply(429, 'SATUSEHAT membatasi permintaan. Pembaruan belum terkonfirmasi. Tunggu ' . $this->response->getHeaderLine('Retry-After') . ' detik sebelum mencoba kembali.');
        }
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
