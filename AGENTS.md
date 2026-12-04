# Standar hasil pemrosesan

## Referensi integrasi SATUSEHAT

- Saat membuat atau mengubah integrasi SATUSEHAT, rujuk modul yang sesuai dengan layanan untuk memeriksa alur pengiriman, field wajib, terminologi, dan referensi antar-resource FHIR. [Playbook SATUSEHAT Kementerian Kesehatan](https://satusehat.kemkes.go.id/platform/docs/id/playbook/)
- Gunakan koleksi Postman di `public/assets/collection/` sebagai referensi lokal untuk contoh request, payload, dan respons sesuai layanan.

## Akses database

- Agen hanya boleh menjalankan operasi baca pada database. Aturan ini berlaku untuk semua environment, termasuk lokal, development, testing, dan production.
- Agen dilarang mengubah data, skema, hak akses, atau konfigurasi database, baik melalui SQL langsung, migration, seeder, skrip, maupun pemanggilan endpoint, job, atau pengujian yang menulis ke database. Larangan ini tetap berlaku jika perubahan direncanakan untuk di-rollback.
- Agen boleh mengubah kode aplikasi dan menyiapkan skrip SQL atau migration di workspace sesuai tugas. Eksekusi perubahan database dilakukan oleh pengguna. Untuk verifikasi alur yang menulis data, gunakan mock tanpa koneksi database.

## Penulisan query model SATUSEHAT

- Tulis query SQL setiap resource langsung di method model yang menjalankannya. Sebutkan nama tabel dan `JOIN` secara eksplisit di query tersebut, dan gunakan parameter binding untuk nilai filter seperti environment.
- Jangan buat method publik yang hanya meneruskan nama tabel atau flag ke helper pembentuk SQL bersama. Untuk DiagnosticReport dan Observation, tulis query masing-masing langsung di `laporanradiologi()` dan `observasiradiologi()`.
- Tulis query sebagai satu blok SQL utuh di setiap method. Jangan merakit atau menyisipkan fragmen SQL dari variabel, termasuk daftar kolom `SELECT`, klausa `JOIN`, atau kondisi `WHERE` yang ditambahkan berdasarkan flag. Tulis kolom dan `JOIN` Observation langsung di query DiagnosticReport jika diperlukan.

## Penulisan JOIN di query SQL

- Gunakan `JOIN` untuk semua penggabungan tabel pada query model SATUSEHAT. Jangan gunakan `LEFT JOIN` atau `LEFT OUTER JOIN`.
- Tulis nama tabel dan alias pada baris `JOIN`, lalu tulis kondisi relasi pada baris `ON`. Contoh penulisan dapat dilihat pada `JOIN SR01_SATUSEHAT_TRANS_ENCOUNTER S` di `app/Models/Satusehat/ProcedureModel.php`.

## Format kondisi

- Tulis seluruh kondisi `if` dan `elseif` pada satu baris, termasuk operator `&&` atau `||` dan kurung kurawal pembuka `{`. Tulis setiap pernyataan di dalam blok pada baris tersendiri dengan indentasi empat spasi.

## Constructor controller SATUSEHAT

- Deklarasikan properti bertipe sebelum `__construct()`. Inisialisasi model, `ResourceLogModel`, dan `SatusehatClient` di constructor sesuai kebutuhan controller.
- Jika controller memerlukan konfigurasi environment, baca `env('CI_ENVIRONMENT')` sekali di constructor dan simpan sebagai `$this->environment`. Jika alur development berbeda, turunkan `$this->isDevelopment` dari properti tersebut.
- Jika payload memerlukan ID organisasi, simpan `(new Satusehat())->organizationId` sebagai `$this->organizationId`. Gunakan properti itu saat menyusun `identifier.system` atau referensi `Organization`.
- Atur header melalui `$this->response` di method endpoint setelah CodeIgniter menginisialisasi respons. Jalankan query, susun payload, dan panggil API di method endpoint.

```php
private DiagnosticReportModel $diagnosticReportModel;
private ResourceLogModel $resourceLogModel;
private SatusehatClient $satusehatClient;
private string $environment;
private bool $isDevelopment;
private string $organizationId;

public function __construct()
{
    $this->diagnosticReportModel = new DiagnosticReportModel();
    $this->resourceLogModel = new ResourceLogModel();
    $this->satusehatClient = new SatusehatClient();
    $this->environment = env('CI_ENVIRONMENT');
    $this->isDevelopment = $this->environment === 'development';
    $this->organizationId = (new Satusehat())->organizationId;
}
```

## Pembuka method endpoint batch SATUSEHAT

- Mulai setiap method endpoint batch dengan header `Cache-Control: no-store`, lalu simpan daftar item dari model di `$resultmodels`. Gunakan `$this->environment` jika query membutuhkan environment.
- Jika daftar item kosong, segera kembalikan JSON dengan `message` yang sesuai dengan layanan dan `results` berupa array kosong. Mulai `foreach` setelah pemeriksaan ini.

```php
$this->response->setHeader('Cache-Control', 'no-store');
$resultmodels = $this->diagnosticReportModel->laporanradiologi($this->environment);

if ($resultmodels === []) {
    return $this->response->setJSON([
        'message' => 'Tidak ada DiagnosticReport radiologi yang perlu diproses.',
        'results' => [],
    ]);
}
```

## Inisialisasi batch dan iterasi

- Setelah pemeriksaan daftar kosong, inisialisasi `$batchResults = [];` sebelum `foreach ($resultmodels as $listdata)`.
- Setiap iterasi dimulai dengan `$result = [];`. Reset `$body` untuk endpoint yang menyusun payload dan `$data` jika dipakai untuk menyiapkan referensi. Susun `$identifier` dari kolom yang sesuai dengan layanan jika payload memerlukannya.
- Isi metadata hasil yang sudah tersedia sebelum validasi dan pemanggilan API. Gunakan `episode_id` jika item berasal dari kunjungan dan isi `resource_type` sesuai layanan. Awali `satusehat_id` dan `upstream_status` dengan `null`, lalu isi ketika nilainya tersedia.

```php
$batchResults = [];

foreach ($resultmodels as $listdata) {
    $result     = [];
    $body       = [];
    $data       = [];
    $identifier = $listdata->TRANS_CO . '-' . $listdata->TEST_ID;

    $result['episode_id']      = $listdata->EPISODE_ID;
    $result['resource_type']   = 'DiagnosticReport';
    $result['satusehat_id']    = null;
    $result['upstream_status'] = null;

    if (! $this->isDevelopment) {
        $data['patient']['id']   = $listdata->PATIENT_ID;
        $data['performer']['id'] = $listdata->PRACTITIONER_ID;
    } else {
        $data['patient']['id']   = SatusehatSandboxFixtures::getRandomPatient()['ihs'];
        $data['performer']['id'] = SatusehatSandboxFixtures::getRandomPractitioner()['ihs'];
    }

    // Lanjutkan dengan validasi dan pemrosesan item.
}
```

## Referensi production dan development

- Untuk endpoint yang menyusun referensi pasien, praktisi, pelaksana, atau lokasi, isi `$data` di setiap iterasi tepat setelah `$result['upstream_status'] = null;`. Gunakan nilai dari `$listdata` pada production dan fixture SATUSEHAT pada development karena IHS ID sandbox terbatas.
- Ambil ID pasien dan praktisi sandbox melalui `SatusehatSandboxFixtures`. Jika payload memakai nomor rekam medis atau lokasi di development, gunakan nomor rekam medis dan ID lokasi uji yang ditetapkan untuk layanan tersebut. Isi setiap field `$data` pada satu baris dan gunakan nilainya saat menyusun field atau referensi terkait di `$body`.

## Format payload

- Susun array payload secara bertingkat. Tulis setiap key, elemen array, serta kurung pembuka dan penutup array bersarang pada baris terpisah dengan indentasi empat spasi per tingkat.
- Aturan format bertingkat ini hanya berlaku untuk payload, seperti `$body` yang dikirim ke SATUSEHAT. Untuk array lain, ikuti format yang sudah digunakan pada bagian kode tersebut.
- Gunakan satu variabel `$body` untuk menyusun payload dan reset dengan `$body = [];` pada awal setiap iterasi kunjungan.

## Respons upstream dan HTTP 429

- Setelah memanggil SATUSEHAT, simpan respons HTTP di `$response`, kode HTTP di `$responsecode`, dan isi JSON yang sudah diurai di `$resource`.
- Jika kode HTTP adalah `429`, panggil `$this->setRateLimitResult($response, $result)`, tambahkan hasil item ke `$batchResults`, lalu hentikan `foreach` dengan `break`. Kembalikan daftar hasil batch melalui respons JSON setelah perulangan.
- Untuk respons lainnya, isi `$result['upstream_status']` dengan `$responsecode` sebelum memvalidasi isi respons.
- Setelah penanganan `429`, jika `env('DEBUG', false) === true`, segera kembalikan isi JSON upstream yang sudah diurai.
- Untuk pembuatan satu resource FHIR, validasi bahwa kode HTTP berada di rentang `2xx`, `resourceType` sesuai dengan jenis resource yang dikirim, dan `id` terisi. Jika salah satu syarat gagal, isi `status` dengan `Upstream Error` dan `message` dengan nama resource serta kode HTTP. Tambahkan hasil item ke `$batchResults` dan lanjutkan ke item berikutnya dengan `continue`.

```php
$response = $this->satusehatClient->post('DiagnosticReport', $body);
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

if ($responsecode < 200 || $responsecode >= 300 || ($resource->resourceType ?? null) !== 'DiagnosticReport' || empty($resource->id)) {
    $result['status'] = 'Upstream Error';
    $result['message'] = 'Pengiriman DiagnosticReport gagal. HTTP ' . $responsecode . '.';
    $batchResults[] = $result;
    continue;
}
```

## Pemulihan resource duplikat

- Tempatkan fungsi pencarian resource yang sudah ada di SATUSEHAT untuk pemulihan di `app/Libraries/SatusehatResourceRecovery.php`. Gunakan `SatusehatClient` untuk pencarian FHIR. Controller memanggil fungsi pencarian, menangani hasil batch, dan menyimpan log melalui `ResourceLogModel`.
- Periksa setiap item `OperationOutcome.issue` dengan `foreach (is_array($issues) ? $issues : [] as $issue)`. Kumpulkan pesan dari `details.text` atau `code` beserta `diagnostics`. Gunakan `issue.code === 'duplicate'` untuk mendeteksi duplikat. Jika layanan tertentu mengirim kode lain untuk duplikat, dukung nomor aturan SATUSEHAT yang terverifikasi, seperti `RuleNumber: 20002` pada Composition.
- Saat duplikat terdeteksi, cari resource yang sudah ada di SATUSEHAT dan cocokkan identitasnya dengan item batch. Untuk Encounter bundle, pastikan Encounter ditemukan secara unik dan Condition terkait sudah lengkap sebelum menyimpan log. Untuk resource tunggal seperti Composition, pastikan hasil pencarian cocok secara unik dengan identifier, pasien, dan Encounter.
- Jika pencarian mengembalikan HTTP `429`, ikuti aturan penghentian batch dan `Retry-After`. Jika hasil pencarian belum lengkap atau ambigu, tambahkan hasil `Check Failed` ke `$batchResults` dan lanjutkan ke item berikutnya.
- Setelah resource yang cocok ditemukan, simpan ID dan metadata dari SATUSEHAT melalui `saveResource()` atau `saveBundle()` sesuai jenis pengiriman. Kembalikan `Success` jika log berhasil disimpan atau `Log Failed` jika gagal. Jangan lakukan POST ulang untuk item yang sudah dipulihkan.

## Penyimpanan log resource

- Setelah respons pembuatan resource lolos validasi, panggil `$this->resourceLogModel->saveResource()` dengan data item, payload, resource yang dikembalikan upstream, kode HTTP, `$this->environment`, dan nilai `jenis` yang sesuai dengan layanan.
- Gunakan status `Success` jika log tersimpan dan `Log Failed` jika resource sudah dibuat tetapi log gagal disimpan. Pada kedua kondisi, sertakan kode HTTP dan ID resource dari upstream. Tambahkan hasil ke `$batchResults`.

```php
$saved = $this->resourceLogModel->saveResource(
    $listdata,
    $body,
    $resource,
    $responsecode,
    $this->environment,
    '1'
);

$result['status']          = $saved ? 'Success' : 'Log Failed';
$result['message']         = $saved ? 'DiagnosticReport berhasil dikirim dan log tersimpan.' : 'DiagnosticReport sudah dibuat, tetapi log gagal disimpan. Periksa sebelum mengirim ulang.';
$result['upstream_status'] = $responsecode;
$result['episode_id']      = $listdata->EPISODE_ID ?? null;
$result['resource_type']   = $resource->resourceType;
$result['satusehat_id']    = $resource->id;

$batchResults[] = $result;
```

## Format hasil

- Tulis setiap field hasil pada satu baris. Letakkan seluruh penugasan, termasuk ekspresi ternary, pada baris yang sama. Gunakan aturan format payload untuk tag atau key dalam array bersarang.
- Gunakan array asosiatif untuk hasil setiap item. Isi setiap field dengan penugasan per key seperti pada contoh. `status` berisi kode hasil, `message` berisi pesan yang dapat dibaca, dan `upstream_status` berisi status HTTP dari layanan upstream atau `null` jika statusnya tidak tersedia.
- Selalu reset variabel sementara dengan `$result = [];` sebelum mengisi hasil baru. Dalam `foreach`, letakkan reset di awal setiap iterasi, sebelum validasi atau pemanggilan API.
- Satu respons boleh memuat satu atau lebih objek hasil. Untuk batch, simpan setiap objek sebagai satu elemen di daftar `results`. Setiap elemen memiliki ketiga field standar yang sama, termasuk saat status antaritem berbeda.

```php
return $this->response->setJSON([
    'results' => $batchResults,
]);
```
