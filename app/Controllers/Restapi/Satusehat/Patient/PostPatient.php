<?php

namespace App\Controllers\Restapi\Satusehat\Patient;

use App\Controllers\BaseController;
use App\Libraries\SatusehatClient;
use App\Libraries\SatusehatResourceRecovery;
use App\Libraries\SatusehatSandboxFixtures;
use App\Models\Satusehat\PatientModel;
use CodeIgniter\HTTP\ResponseInterface;
use DateTimeImmutable;

class PostPatient extends BaseController
{
    private PatientModel $patientModel;
    private SatusehatClient $satusehatClient;
    private SatusehatResourceRecovery $resourceRecovery;
    private string $environment;
    private bool $isDevelopment;

    public function __construct()
    {
        $this->patientModel = new PatientModel();
        $this->satusehatClient = new SatusehatClient();
        $this->resourceRecovery = new SatusehatResourceRecovery($this->satusehatClient);
        $this->environment = env('CI_ENVIRONMENT');
        $this->isDevelopment = $this->environment === 'development';
    }

    public function PatientNewborn(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $resultmodels = $this->patientModel->datapasiennewborn();
        if ($resultmodels === []) {
            return $this->response->setJSON([
                'message' => 'Tidak ada pasien newborn yang perlu diproses.',
                'results' => [],
            ]);
        }
        $batchResults = [];
        foreach ($resultmodels as $listdata) {
            $result                    = [];
            $body = [];
            if (! $this->isDevelopment) {
                $nikIbu = trim((string) ($listdata->IBU_NO_IDENTITAS ?? ''));
            } else {
                $nikIbu = SatusehatSandboxFixtures::getRandomPatient()['nik'];
                $listdata = clone $listdata;
                $listdata->AYAH_NO_IDENTITAS = SatusehatSandboxFixtures::getRandomPatient()['nik'];
            }
            $body['resourceType'] = 'Patient';
            $body['meta'] = [
                'profile' => [
                    'https://fhir.kemkes.go.id/r4/StructureDefinition/Patient',
                ],
            ];
            foreach (['IBU_NO_IDENTITAS' => 'nik-ibu', 'NO_KK' => 'kk'] as $column => $type) {
                $value = trim((string) ($listdata->{$column} ?? ''));
                if ($column === 'IBU_NO_IDENTITAS') {
                    $value = $nikIbu;
                }
                if ($value !== '') {
                    $body['identifier'][] = [
                        'use' => 'official',
                        'system' => 'https://fhir.kemkes.go.id/id/' . $type,
                        'value' => $value,
                    ];
                }
            }
            $body['active'] = true;
            $name = trim((string) ($listdata->NAMA_BAYI ?? ''));
            if ($name !== '') {
                $body['name'] = [
                    [
                        'use' => 'official',
                        'text' => $name,
                    ],
                ];
            }
            $genders = ['L' => 'male', 'P' => 'female', 'MALE' => 'male', 'FEMALE' => 'female'];
            $gender = strtoupper(trim((string) ($listdata->JNS_KELAMIN ?? '')));
            if (isset($genders[$gender])) {
                $body['gender'] = $genders[$gender];
            }
            $birth = trim((string) ($listdata->TGL_LAHIR_BAYI ?? ''));
            if ($birth !== '') {
                $body['birthDate'] = $birth;
            }
            $address = [];
            $line = trim((string) ($listdata->AYAH_ALAMAT ?? ''));
            if ($line !== '') {
                $address['line'] = [$line];
            }
            $codes = [];
            foreach (['PROVINSIID' => 'province', 'KABUPATENID' => 'city', 'KECAMATANID' => 'district', 'KELURAHANID' => 'village', 'RT' => 'rt', 'RW' => 'rw'] as $column => $code) {
                $value = trim((string) ($listdata->{$column} ?? ''));
                if ($value !== '') {
                    $codes[] = [
                        'url' => $code,
                        'valueCode' => $value,
                    ];
                }
            }
            if ($codes !== []) {
                $address['extension'] = [
                    [
                        'url' => 'https://fhir.kemkes.go.id/r4/StructureDefinition/administrativeCode',
                        'extension' => $codes,
                    ],
                ];
            }
            if ($address !== []) {
                $address['country'] = 'ID';
                $body['address'] = [array_merge(['use' => 'home'], $address)];
            }
            $multipleBirth = strtoupper(trim((string) ($listdata->IS_KEMBAR ?? '')));
            if ($multipleBirth === 'F') {
                $body['multipleBirthInteger'] = 0;
            }
            foreach (['NAMA_IBU', 'NAMA_AYAH'] as $column) {
                $name = trim((string) ($listdata->{$column} ?? ''));
                if ($name !== '') {
                    $body['contact'][] = [
                        'relationship' => [
                            [
                                'coding' => [
                                    [
                                        'system' => 'http://terminology.hl7.org/CodeSystem/v2-0131',
                                        'code' => 'C',
                                    ],
                                ],
                            ],
                        ],
                        'name' => [
                            'use' => 'official',
                            'text' => $name,
                        ],
                    ];
                }
            }
            $result['pasien_id']       = $listdata->PASIEN_ID;
            $result['no_identitas']    = $nikIbu;
            $result['patient_name']    = $listdata->NAMA_BAYI ?? null;
            $result['resource_type']   = 'Patient';
            $result['satusehat_id']    = null;
            $result['upstream_status'] = null;
            $birthDate                 = DateTimeImmutable::createFromFormat('!Y-m-d', $body['birthDate'] ?? '');

            $missing = [];
            foreach (['PROVINSIID', 'KABUPATENID', 'KECAMATANID', 'KELURAHANID'] as $column) {
                if (trim((string) ($listdata->{$column} ?? '')) === '') {
                    $missing[] = $column;
                }
            }
            if (! isset($body['multipleBirthInteger'])) {
                $missing[] = $multipleBirth === 'T' ? 'urutan lahir bayi kembar' : 'IS_KEMBAR';
            }
            if ($missing !== []) {
                $result['status'] = 'Check Failed';
                $result['message'] = 'Data wajib newborn belum valid: ' . implode(', ', $missing) . '.';
                $batchResults[] = $result;
                continue;
            }

            if (! preg_match('/^[0-9]{16}$/D', $nikIbu) || empty($body['name']) || ! $birthDate || $birthDate->format('Y-m-d') !== ($body['birthDate'] ?? '')) {
                $result['status'] = 'Check Failed';
                $result['message'] = 'NIK ibu, nama bayi, atau tanggal lahir belum valid.';
                $batchResults[] = $result;
                continue;
            }

            // Periksa pasien yang sudah ada sebelum membuat record baru.
            [$response, $matches, $complete] = $this->resourceRecovery->findPatientNewborn(
                $nikIbu,
                $body['name'][0]['text'],
                $body['birthDate']
            );
            $responsecode = $response->getStatusCode();
            $result['upstream_status'] = $responsecode;
            if ($responsecode === 429) {
                $this->setRateLimitResult($response, $result);
                $batchResults[] = $result;
                break;
            }
            if (! $complete || count($matches) > 1) {
                $result['status'] = 'Check Failed';
                $result['message'] = ! $complete ? 'Respons pencarian newborn belum lengkap atau formatnya tidak valid. Periksa respons SATUSEHAT.' : 'Lebih dari satu newborn cocok dengan NIK ibu, nama, dan tanggal lahir. Periksa data sebelum membuat pasien.';
                $batchResults[] = $result;
                continue;
            }
            $resource = $matches === [] ? null : reset($matches);
            if ($resource === null) {
                $response = $this->satusehatClient->post('Patient', $body);
                $responsecode = $response->getStatusCode();
                $resource = json_decode($response->getBody());
                if ($responsecode === 429) {
                    $this->setRateLimitResult($response, $result);
                    $batchResults[] = $result;
                    break;
                }
                $result['upstream_status'] = $responsecode;
                if (env('DEBUG', false) === true) {
                    return $this->response->setJSON($resource);
                }
            }
            if ($responsecode < 200 || $responsecode >= 300 || ($resource->resourceType ?? '') !== 'Patient' || ! is_string($resource->id ?? null) || ! preg_match('/^[A-Za-z0-9.-]{1,64}$/D', $resource->id)) {
                $result['status'] = 'Upstream Error';
                $result['message'] = 'Patient newborn gagal diproses. HTTP ' . $responsecode . '.';
                $batchResults[] = $result;
                continue;
            }
            $saved = $this->patientModel->updatepatientnewborn((string) $listdata->PASIEN_ID, $resource->id);
            $result['status'] = $saved ? 'Success' : 'Log Failed';
            $result['message'] = $saved ? 'IHS newborn tersimpan.' : 'Patient tersedia, tetapi IHS lokal gagal disimpan. Periksa sebelum mengirim ulang.';
            $result['satusehat_id'] = $resource->id;
            $batchResults[] = $result;
        }
        return $this->response->setJSON([
            'results' => $batchResults,
        ]);
    }
}
