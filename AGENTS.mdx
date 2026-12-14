# Standar hasil pemrosesan

## Peta struktur proyek

```text
interoperabilitas/
├── app/
│   ├── Config/Routes.php                       # Registrasi rute halaman dan REST API
│   ├── Modules/                                # Controller, model, dan view HMVC
│   │   ├── Landingpage/
│   │   │   ├── Controllers/Landingpage.php     # Halaman utama
│   │   │   └── Views/v_Landingpage.php          # Konten dan navigasi beranda
│   │   ├── Auth/
│   │   │   ├── Controllers/Auth.php            # Menampilkan halaman login
│   │   │   ├── Models/ModelAuth.php            # Query baca kredensial dan data sesi
│   │   │   └── Views/v_Auth.php                 # Konten formulir login
│   │   └── Monitoring/
│   │       ├── Controllers/Satusehat.php        # Dashboard dan respons data monitoring
│   │       ├── Models/ModelSatusehat.php         # Query baca log SATUSEHAT
│   │       └── Views/v_Satusehat.php             # Tampilan dashboard
│   ├── Views/template/
│   │   ├── dashboard-light-blank.php            # Layout halaman login
│   │   ├── dashboard-light-aside.php            # Layout dashboard dengan menu sidebar
│   │   ├── aside.php                           # Sidebar, status menu aktif, dan tombol ringkas
│   │   ├── header.php                          # Navigasi header dan identitas akun
│   │   ├── head.php                            # Metadata, favicon, dan stylesheet
│   │   ├── script.php                          # JavaScript bersama
│   │   └── footer.php                          # Partial footer untuk layout yang menyertakannya
│   ├── Controllers/Restapi/Satusehat/           # Endpoint integrasi per resource FHIR
│   ├── Models/Satusehat/                        # Query batch dan model pendukung integrasi
│   ├── Models/Modelrouting.php                  # Katalog menu berdasarkan akses pengguna
│   └── Libraries/SatusehatResourceRecovery.php # Pencarian resource saat pemulihan duplikat
├── public/                                     # Direktori yang dilayani web server
│   ├── index.php                               # Front controller CodeIgniter
│   ├── rsudpm.png                              # Favicon aplikasi
│   └── assets/
│       ├── css/
│       │   ├── landingpage/landingpage.css      # Tampilan beranda
│       │   ├── auth/login.css                   # Tampilan rute auth/login
│       │   ├── monitoring/dashboard.css        # Tampilan dashboard
│       │   └── root/geometric-banner.css        # Gaya banner bersama dari template
│       ├── js/monitoring/dashboard.js           # Interaksi dashboard
│       └── collection/                         # Contoh request dan respons di Postman
├── nodejs/                                     # Runner REST API dan konfigurasi PM2
├── tests/                                      # Pengujian aplikasi
└── docs/design/pallate_color.md                 # Palet warna antarmuka
```

### Rute utama

| Metode dan rute | Controller | Keterangan |
| --- | --- | --- |
| `GET /` | `Landingpage::index` | Menampilkan beranda dan tautan ke login serta monitoring. |
| `GET /auth/login` | `Auth::login` | Menampilkan formulir login. |
| `POST /auth/login` | `Auth::authenticate` | Memeriksa kredensial dengan `ModelAuth` dan membuat sesi pengguna. |
| `GET /monitoring/satusehat` | `Satusehat::index` | Menampilkan dashboard atau respons data sesuai parameter `format`. |
| `GET /developer/modules` | `Modules::index` | Menampilkan struktur katalog modul SATUSEHAT bagi pengguna yang sudah masuk. |
| `POST /restapi/satusehat/<endpoint>` | Controller di `app/Controllers/Restapi/Satusehat/` | Menjalankan operasi integrasi SATUSEHAT dengan filter `satusehatToken`. |

Daftarkan rute di `app/Config/Routes.php`. Path pada tabel relatif terhadap URL aplikasi. Saat XAMPP memasang aplikasi di `/interoperabilitas`, arahkan pemetaan web server ke folder `public/`.

## Aturan umum

Aturan umum berikut berlaku untuk Modular HMVC dan REST API.

**Akses database**

- Agen hanya boleh menjalankan operasi baca pada database. Aturan ini berlaku untuk semua environment, termasuk lokal, development, testing, dan production.
- Agen dilarang mengubah data, skema, hak akses, atau konfigurasi database, baik melalui SQL langsung, migration, seeder, skrip, maupun pemanggilan endpoint, job, atau pengujian yang menulis ke database. Larangan ini tetap berlaku jika perubahan direncanakan untuk di-rollback.
- Agen boleh mengubah kode aplikasi dan menyiapkan skrip SQL atau migration di workspace sesuai tugas. Eksekusi perubahan database dilakukan oleh pengguna. Untuk verifikasi alur yang menulis data, gunakan mock tanpa koneksi database.

**Impor PHP**

- Deklarasikan `use RuntimeException;` atau impor kelas PHP lainnya hanya jika kelas tersebut dirujuk melalui nama impornya di file yang sama. Hapus impor yang tidak dipakai.

**Format kondisi**

- Tulis seluruh kondisi `if` dan `elseif` pada satu baris, termasuk operator `&&` atau `||` dan kurung kurawal pembuka `{`. Tulis setiap pernyataan di dalam blok pada baris tersendiri dengan indentasi empat spasi.

## Modular HMVC

Bagian ini berlaku untuk controller, model, view, dan aset antarmuka modul di `app/Modules/`.

### Struktur, rute, dan tanggung jawab

- Simpan controller di `app/Modules/<Modul>/Controllers/<Controller>.php`. Samakan nama file dan nama kelas. Gunakan namespace `App\Modules\<Modul>\Controllers` dan daftarkan metode HTTP serta target controller di `app/Config/Routes.php`.
- Controller membaca parameter request, memanggil model bila membutuhkan data, menyiapkan data view, dan mengembalikan respons. Tempatkan query modul di model pasangannya. View menampilkan data yang diterima dan menyimpan markup halaman.
- Gunakan nama kelas controller dengan kapitalisasi yang sama untuk view utama `Views/v_<Controller>.php` dan model utama `Models/Model<Controller>.php`. Contohnya `Satusehat`, `v_Satusehat.php`, dan `ModelSatusehat.php`. Tambahkan model saat modul membutuhkan akses data. Sesuaikan namespace, impor, rute, dan pemanggilan view yang terdampak saat mengganti nama.

### Kontrak data view dan layout

- Di awal setiap view modul dan layout bersama, deklarasikan variabel yang diterima dari controller atau pemanggil view dengan PHPDoc `@var` sesuai tipe datanya. Contoh `/** @var string $environment */` dan `/** @var array<string, string> $tables */`.
- Jika layout dapat dirender tanpa salah satu variabel, inisialisasi nilai cadangannya sebelum dipakai. Contohnya, deklarasikan `$contents` sebagai `string|null` dan gunakan `$contents = $contents ?? '';` sebelum mencetak konten. Periksa diagnostik variabel tidak terdefinisi pada view dan layout yang diubah.
- Gunakan `esc()` untuk nilai teks dan atribut HTML dengan konteks yang sesuai. Render `$contents` sebagai HTML yang dihasilkan oleh view modul, dengan nilai dinamis di dalam view sudah di-escape sesuai konteksnya.

### Layout dan partial bersama

- Gunakan nama sistem **Interoperabilitas SATUSEHAT** untuk judul bawaan, metadata, label navigasi, header, footer, dan pesan antarmuka. Hapus label INFINITE dari kode yang diadaptasi. Referensi proyek lain digunakan untuk struktur dan perilaku komponen dengan identitas yang disesuaikan untuk sistem ini.
- Area akun di header memakai partial `user.php`, dengan tombol avatar yang membuka dropdown identitas pengguna. Tampilkan nama pengguna di dalam dropdown. Ambil avatar dari `public/assets/media/avatars/<user_id>.jpg` setelah memvalidasi ID pengguna dan keberadaan file. Gunakan `blank.png` sebagai avatar cadangan.

- Simpan layout dan partial lintas modul di `app/Views/template/`. Gunakan `dashboard-light-blank.php` untuk login dan `dashboard-light-aside.php` untuk dashboard dengan sidebar. Layout menyertakan `head.php` dan `script.php`. View modul yang dirender sebagai `$contents` hanya berisi markup konten halaman.
- BaseController otomatis menyiapkan data menu pada inisialisasi request halaman dan membagikannya ke renderer menggunakan `Modelrouting` untuk membaca katalog berdasarkan ID pengguna dari sesi. `aside.php` dan `header.php` memakai daftar menu yang sama dan menandai rute aktif. Tampilkan hanya tautan katalog yang mengarah ke rute GET statis yang terdaftar. Akses endpoint mengikuti aturan autentikasi dan otorisasi rute.
- `head.php` menangani metadata dan stylesheet, sedangkan `script.php` menangani JavaScript template. Sertakan `footer.php` dari layout yang membutuhkan footer. Gunakan identitas Interoperabilitas SATUSEHAT pada partial bersama.
- Gunakan bahasa Indonesia pada layout dan identitas Interoperabilitas SATUSEHAT pada metadata template. Arahkan favicon ke `public/rsudpm.png`. Bentuk URL aset dari direktori front controller saat aplikasi dipasang di subdirektori dan gunakan `base_url()` sebagai nilai cadangan.

### Aset bersama dan aset halaman

Aturan hierarki katalog menu menggunakan kolom `PARENT`. Nilai `C` adalah judul kategori, `Y` adalah menu di bawah kategori yang membuka submenu, dan `N` adalah tautan akhir. Hubungkan anak ke induknya melalui `MODULES_HEADER_ID` dan `MODULES_ID`. Menu `N` dirender sebagai tautan tanpa pembuka submenu.

- Halaman Developer → Modules menampilkan katalog baca-saja sebagai daftar bertingkat dengan urutan `URUT`, jenis menu, status, dan rute. Pertahankan induk saat pencarian menemukan anak. Aktifkan tautan hanya untuk rute GET yang terdaftar.

- Simpan CSS lintas modul di `public/assets/css/root/` dan JavaScript lintas modul di `public/assets/js/root/`. Template memuat file berekstensi sesuai langsung dari folder tersebut dalam urutan nama file, sesudah pustaka bersama dan sebelum aset khusus halaman. Gunakan class komponen untuk membatasi lingkup CSS bersama.
- Untuk halaman yang menggunakan layout bersama, ikuti pola `public/assets/css/<segmen-pertama>/<segmen-kedua>.css` dan `public/assets/js/<segmen-pertama>/<segmen-kedua>.js`. Template memvalidasi kedua segmen rute CodeIgniter dan memuat file jika tersedia. Contohnya, `auth/login` memuat `assets/css/auth/login.css`.
- Gunakan nama file yang ditetapkan pengguna jika berbeda dari pola rute. CSS dashboard `assets/css/monitoring/dashboard.css` diteruskan melalui `pageStyles`. Skrip `assets/js/monitoring/dashboard.js` dimuat melalui tag `<script src="...">` di view Monitoring. Pilih satu cara pemuatan untuk setiap file agar tidak dimuat dua kali.
- View mandiri seperti `v_Landingpage.php` memuat asetnya sendiri. Tempatkan CSS dan logika JavaScript halaman pada file masing-masing di `public/assets/`.

### Jenis font antarmuka

- Gunakan Poppins untuk seluruh antarmuka melalui stylesheet bersama di `app/Views/template/head.php` berikut.

  ```html
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
  ```

- Jangan menambahkan atau mengimpor jenis font lain untuk teks antarmuka. Elemen halaman, input, tombol, dan komponen modul harus mewarisi font Poppins dari template. Pada view mandiri, gunakan stylesheet Poppins yang sama.
- Pertahankan font ikon bawaan pustaka ikon sesuai fungsi ikonnya.

### Penggunaan palet warna

- Gunakan [indeks panduan desain Interoperabilitas](docs/design/README.md) untuk layout, kontrol, status, filter, tabel, grafik, dan pemeriksaan UI. Gunakan `developer/component` untuk contoh komponen yang tersedia.

- Gunakan [panduan kartu tabel dan daftar](docs/design/table-card.md) untuk kartu berisi data. Tempatkan judul dan deskripsi di kiri header, serta pencarian di kanan. Pada layar hingga 575 px, letakkan pencarian di bawah judul dengan lebar penuh. Gunakan kelas `app-table-card`, `app-table-heading`, `app-table-title`, `app-table-description`, dan `app-table-search` dari CSS bersama.

Gunakan [palet warna antarmuka](docs/design/pallate_color.md) saat membuat atau mengubah antarmuka modul HMVC. Pertahankan pasangan warna latar dan teks untuk status kesalahan dan peringatan.

## REST API

Bagian ini berlaku untuk integrasi REST API SATUSEHAT dan runner di `nodejs/`.

### Referensi integrasi SATUSEHAT

- Saat membuat atau mengubah integrasi SATUSEHAT, rujuk modul yang sesuai dengan layanan untuk memeriksa alur pengiriman, field wajib, terminologi, dan referensi antar-resource FHIR. [Playbook SATUSEHAT Kementerian Kesehatan](https://satusehat.kemkes.go.id/platform/docs/id/playbook/)
- Gunakan koleksi Postman di `public/assets/collection/` sebagai referensi lokal untuk contoh request, payload, dan respons sesuai layanan.

### Penamaan file JavaScript resource SATUSEHAT

- Gunakan nama resource FHIR dalam huruf kecil sebagai awalan semua runner di `nodejs/`, lalu pisahkan layanan atau tindakan dengan underscore. Contoh `observation_rj_ttv_nadi.js`, `encounter_rj.js`, `servicerequest_lab.js`, dan `medicationrequest_order_nonracikan.js`. Runner tanpa keterangan tambahan memakai nama resource, seperti `patient.js` dan `practitioner.js`. Sesuaikan referensi script pada konfigurasi ketika mengganti nama file.

### Penulisan query model SATUSEHAT

- Untuk query batch resource lanjutan yang mensyaratkan Encounter sudah tercatat, gunakan `FROM SR01_SATUSEHAT_TRANS_ENCOUNTER A` sebagai sumber utama kandidat kunjungan. Hubungkan tabel sumber layanan dengan `JOIN` dan ambil ID Encounter dari `A.RESOURCE_ID`. Terapkan filter environment dan status Encounter yang berlaku, pertahankan satu baris per item layanan, lalu terapkan pengurutan dan batas batch. Untuk pembuatan Encounter pertama dan resource yang tidak bergantung pada Encounter, gunakan tabel sumber sesuai alur layanannya.

- Dalam query batch resource lanjutan yang menggunakan `SR01_SATUSEHAT_TRANS_ENCOUNTER A`, selalu gunakan `A.PASIEN_ID` dan `A.EPISODE_ID` sebagai sumber ID pasien dan episode pada hasil query serta pencocokan worklist dan log. Cocokkan kolom pasien dan episode dari tabel layanan dengan kedua kolom tersebut pada kondisi `JOIN`.

- Jangan gunakan pola `ROW_NUMBER() AS ITEM_RANK` dengan filter `WHERE ITEM_RANK = 1`. Jika satu item memiliki beberapa baris sumber, pilih baris yang sesuai di SQL dengan urutan yang deterministik sebelum menerapkan batas batch.
- Jangan gunakan `ROWID` atau subquery skalar berkorelasi yang membandingkan `ROWID` untuk memilih satu baris sumber pada query batch. Saring baris sumber yang valid, pilih satu hasil per kunci item secara deterministik di SQL, lalu hubungkan hasilnya dengan `JOIN`. Utamakan tanggal terbaru dan gunakan kunci atau kolom data yang stabil sebagai pembeda saat tanggal sama. Kolom yang dipakai bersama harus berasal dari baris sumber yang sama.

- Urutkan hasil query batch dengan `ORDER BY CREATED_DATE DESC` sebagai urutan utama, lalu gunakan `FETCH FIRST 10 ROWS ONLY`. Untuk query dengan `GROUP BY`, gunakan `ORDER BY MAX(A.CREATED_DATE) DESC NULLS LAST` sebagai urutan utama dan sesuaikan alias `A` dengan tabel sumber tanggal. Kembalikan hasil `getResult()` langsung dari method model. Lakukan pengelompokan atau pengurutan yang diperlukan di SQL, tanpa perulangan atau pengurutan ulang hasil query di PHP pada model.
- Khusus query batch Encounter Rawat Jalan dan IGD, gunakan `ORDER BY A.TGL_MASUK DESC` sebagai urutan utama sebelum `FETCH FIRST 10 ROWS ONLY`.

- Gunakan satu model utama khusus untuk setiap controller resource SATUSEHAT. Tempatkan query pengambilan data resource di model pasangannya, misalnya `PostObservation` memakai `ObservationModel` dan `PostDiagnosticReport` memakai `DiagnosticReportModel`. Model pendukung seperti `ResourceLogModel` dapat dipakai bersama.
- Tulis query SQL setiap resource langsung di method model yang menjalankannya. Sebutkan nama tabel dan `JOIN` secara eksplisit di query tersebut, dan gunakan parameter binding untuk nilai filter seperti environment.
- Jangan buat method publik yang hanya meneruskan nama tabel atau flag ke helper pembentuk SQL bersama. Tulis query DiagnosticReport langsung di `DiagnosticReportModel::laporanradiologi()` dan query Observation di `ObservationModel::observasiradiologi()`.
- Tulis query sebagai satu blok SQL utuh di setiap method. Jangan merakit atau menyisipkan fragmen SQL dari variabel, termasuk daftar kolom `SELECT`, klausa `JOIN`, atau kondisi `WHERE` yang ditambahkan berdasarkan flag. Tulis kolom dan `JOIN` Observation langsung di query DiagnosticReport jika diperlukan.

### Performa query batch SATUSEHAT

- Pilih hanya kolom yang diperlukan oleh controller dan penyimpanan log. Gunakan `EXISTS` untuk memeriksa keberadaan baris dan `NOT EXISTS` untuk mengecualikan item yang lognya sudah berhasil. Gunakan `JOIN` jika kolom tabel terkait diperlukan di hasil.
- Pertahankan satu baris per item logis sebelum menerapkan batas batch. Periksa kardinalitas relasi sebelum menambahkan JOIN agar satu item tidak dikirim berulang dan nilai agregat seperti jumlah obat tidak terhitung ganda. Gunakan kolom pembeda yang stabil jika tanggal pengurutan sama.
- Pertahankan filter layanan, environment, persetujuan, status, dan deduplikasi saat mengoptimalkan query. Untuk kolom relasi dan filter, utamakan perbandingan langsung dengan tipe data yang sesuai. Gunakan `UPPER`, `TRIM`, atau konversi tipe saat normalisasi memang diperlukan oleh data sumber.
- Jika akses baca tersedia, verifikasi perubahan dengan membandingkan jumlah dan kunci item hasil query sebelum dan sesudah. Gunakan rencana eksekusi atau statistik SELECT yang tersedia untuk menilai performa. Siapkan usulan SQL indeks di workspace jika diperlukan dan serahkan eksekusinya kepada pengguna.

### Penulisan JOIN di query SQL

- Gunakan `JOIN` untuk semua penggabungan tabel pada query model SATUSEHAT. Jangan gunakan `LEFT JOIN` atau `LEFT OUTER JOIN`.
- Ambil `PRACTITIONER_ID` dari `IHS_ID` melalui `JOIN` ke `SR01_GEN_USER_DATA`. Jangan gunakan subquery skalar berkorelasi di daftar `SELECT` untuk mengambil ID praktisi. Pertahankan kondisi pencocokan lokasi dan pengguna serta filter status aktif dan IHS ID yang berlaku. Jika beberapa baris praktisi cocok, selesaikan duplikasi secara deterministik di SQL sebelum menerapkan batas batch agar hasil tetap satu baris per item layanan.
- Tulis nama tabel dan alias pada baris `JOIN`, lalu tulis kondisi relasi pada baris `ON`. Contoh penulisan dapat dilihat pada `JOIN SR01_SATUSEHAT_TRANS_ENCOUNTER S` di `app/Models/Satusehat/ProcedureModel.php`.

### Constructor controller SATUSEHAT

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

### Pembuka method endpoint batch SATUSEHAT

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

### Inisialisasi batch dan iterasi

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

### Referensi production dan development

- Isi referensi lokal atau fixture yang sudah tersedia ke `$data` tepat setelah `$result['upstream_status'] = null;`. Gunakan nilai dari `$listdata` pada production dan fixture SATUSEHAT pada development. Untuk referensi yang wajib berasal dari resource upstream, isi setelah respons GET lolos validasi. Aturan khusus pasien dari Encounter di bawah berlaku pada kedua environment.
- Ambil ID pasien dan praktisi sandbox melalui `SatusehatSandboxFixtures`. Jika payload memakai nomor rekam medis atau lokasi di development, gunakan nomor rekam medis dan ID lokasi uji yang ditetapkan untuk layanan tersebut. Isi setiap field `$data` pada satu baris dan gunakan nilainya saat menyusun field atau referensi terkait di `$body`.

### Referensi subject dari Encounter

- Untuk resource lanjutan yang membawa referensi pasien, ambil `Encounter.subject.reference` dari hasil GET `Encounter/{ENCOUNTER_ID}` pada environment yang sama. Tulis nilainya di field FHIR yang sesuai, misalnya `subject.reference` atau `patient.reference`. Pengecualian berlaku untuk EOC, Patient, Practitioner, pembuatan Encounter pertama, dan resource yang tidak memiliki field pasien seperti Medication.
- Pada alur ini, model mengambil `ENCOUNTER_ID` dari tabel transaksi Encounter. Query model cukup memakai ID tersebut tanpa `JOIN` ke tabel pasien untuk mengambil subject. Gunakan referensi `Patient/{id}` dari respons Encounter pada production dan development.
- Pemeriksaan ulang persetujuan pasien pada `SR01_GEN_PASIEN_MS` dengan pola `AND EXISTS` hanya berlaku untuk alur Encounter atau Patient bila diperlukan. Untuk resource yang menggunakan Encounter yang sudah tercatat, jangan tambahkan `JOIN` atau subquery `EXISTS` ke tabel pasien hanya untuk mengulang pemeriksaan `AKTIF`, `ACC_SATUSEHAT`, atau `ACC_SATUSEHAT_FASKES`.
- Tangani HTTP `429` dengan `setRateLimitResult()` dan hentikan batch. Jika pencarian gagal, Encounter berbeda, atau referensi pasien kosong atau tidak valid, catat hasil item dan lanjutkan ke item berikutnya sebelum menyusun payload.

```php
$encounterResponse = $this->satusehatClient->get('Encounter/' . $listdata->ENCOUNTER_ID);
$encounterStatus = $encounterResponse->getStatusCode();

if ($encounterStatus === 429) {
    $this->setRateLimitResult($encounterResponse, $result);
    $batchResults[] = $result;
    break;
}

$encounter = json_decode($encounterResponse->getBody());
$subject = $encounter->subject->reference ?? '';

if ($encounterStatus !== 200 || ($encounter->resourceType ?? null) !== 'Encounter' || ($encounter->id ?? null) !== $listdata->ENCOUNTER_ID || ! is_string($subject) || ! preg_match('~^Patient/[A-Za-z0-9.-]{1,64}$~D', $subject)) {
    $result['status']          = 'Upstream Error';
    $result['message']         = 'Referensi pasien pada Encounter tidak tersedia atau tidak cocok.';
    $result['upstream_status'] = $encounterStatus;
    $batchResults[] = $result;
    continue;
}

$body['subject'] = [
    'reference' => $subject,
];
```

### Format payload

- Susun array payload secara bertingkat. Tulis setiap key, elemen array, serta kurung pembuka dan penutup array bersarang pada baris terpisah dengan indentasi empat spasi per tingkat.
- Aturan format bertingkat ini hanya berlaku untuk payload, seperti `$body` yang dikirim ke SATUSEHAT. Untuk array lain, ikuti format yang sudah digunakan pada bagian kode tersebut.
- Gunakan satu variabel `$body` untuk menyusun payload dan reset dengan `$body = [];` pada awal setiap iterasi kunjungan.

### Respons upstream dan HTTP 429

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

### Penulisan fungsi pencarian SATUSEHAT

- Tempatkan pencarian di `app/Libraries/SatusehatResourceRecovery.php`. Buat satu method untuk masing-masing resource. Tulis nama resource, parameter GET, dan validasi hasil langsung di method tersebut. Jangan meneruskan nama resource, query, payload, dan identifier ke helper pencarian generik seperti `findMatchingResource()`.
- Gunakan `findConditions()`, `findComposition()`, dan `findServiceRequest()` sebagai contoh urutan pemrosesan dalam setiap method pencarian. Panggil GET melalui `SatusehatClient`, simpan kode HTTP di `$responsecode`, uraikan isi respons ke `$bundle`, lalu ambil `$entries`. Validasi HTTP `200`, resource `Bundle` bertipe `searchset`, dan `entry` berupa array sebelum mengolah hasil. Aturan Bundle berlaku untuk pencarian koleksi. GET langsung berdasarkan ID memvalidasi jenis resource dan ID yang diminta.
- Tolak hasil yang masih memiliki tautan `next`. Dalam iterasi `$entries`, periksa `OperationOutcome` dan hentikan pencarian jika ada issue berlevel `error` atau `fatal`. Hitung entri resource di luar `OperationOutcome` dan pastikan jumlahnya sesuai `Bundle.total` jika tersedia.
- Kembalikan `[$response, $hasil]` agar controller bisa membaca status HTTP dan `Retry-After`. Gunakan `null` jika pencarian gagal, hasil belum lengkap, atau kecocokan resource tunggal belum unik sesuai aturan resource tersebut. Untuk pencarian daftar seperti Condition, kembalikan daftar yang sudah divalidasi, termasuk array kosong jika tidak ada hasil dan pencarian berhasil.

### Pemulihan resource duplikat

- Controller memanggil method pencarian di `SatusehatResourceRecovery`, menangani hasil batch, dan menyimpan log melalui `ResourceLogModel`.
- Periksa semua item `OperationOutcome.issue` dengan `foreach (is_array($issues) ? $issues : [] as $issue)`. Kumpulkan pesan dari `details.text` atau `code` beserta `diagnostics`. Jika salah satu issue memiliki `issue.code === 'duplicate'`, tandai item batch sebagai duplikat. Jika SATUSEHAT memberi kode issue lain, gunakan nomor aturan duplikat yang terverifikasi, seperti `RuleNumber: 20002` pada Composition dan ServiceRequest.
- Setelah memeriksa seluruh issue, lakukan satu alur pencarian resource yang sudah ada untuk setiap item duplikat sebelum penanganan error umum. Untuk Encounter bundle, pastikan Encounter ditemukan secara unik dan Condition terkait sudah lengkap sebelum menyimpan log. Untuk resource tunggal seperti Composition dan ServiceRequest, pastikan hasil pencarian cocok secara unik dengan identifier, pasien, dan Encounter.
- Untuk Procedure, jika beberapa hasil cocok dengan Encounter, pasien, serta sistem dan nilai identifier, gunakan kecocokan terakhir sesuai urutan `Bundle.entry` dari respons pencarian yang lengkap. Simpan ID Procedure terpilih ke log. Jika tidak ada kecocokan, kembalikan `Check Failed` dengan detail pencarian.
- Untuk Observation, jika beberapa hasil cocok dengan Encounter, pasien, serta sistem dan nilai identifier, pilih kecocokan terakhir sesuai urutan `Bundle.entry` dari respons pencarian yang lengkap. Jika payload membawa `basedOn`, cocokkan referensi tersebut juga. Simpan ID Observation terpilih ke log. Tetap validasi kelengkapan Bundle, jumlah entri, dan OperationOutcome sebelum menerima hasil. Jika tidak ada kecocokan, kembalikan `Check Failed`.
- Jika pencarian mengembalikan HTTP `429`, ikuti aturan penghentian batch dan `Retry-After`. Jika hasil pencarian belum lengkap atau ambigu, isi `upstream_status` dari respons pencarian, tambahkan hasil `Check Failed` ke `$batchResults`, dan lanjutkan ke item berikutnya.
- Setelah resource yang cocok ditemukan, simpan ID dan metadata dari SATUSEHAT melalui `saveResource()` atau `saveBundle()` sesuai jenis pengiriman. Kembalikan `Success` jika log berhasil disimpan atau `Log Failed` jika gagal. Jangan lakukan POST ulang untuk item yang sudah dipulihkan.

#### Contoh penanganan error ServiceRequest

Letakkan blok ini di dalam foreach setelah penanganan HTTP 429 dari POST dan blok DEBUG, sebelum penyimpanan log. Setelah pencarian duplikat berhasil, gunakan resource yang ditemukan dan kode HTTP pencarian untuk validasi serta penyimpanan log.

```php
$issues = $resource->issue ?? [];
$messages = [];
$isDuplicate = false;
if (($resource->resourceType ?? null) === 'OperationOutcome') {
    foreach (is_array($issues) ? $issues : [] as $issue) {
        $text = $issue->details->text ?? $issue->code ?? '';
        $diagnostics = $issue->diagnostics ?? '';
        $detail = trim($text . ' ' . $diagnostics);
        if ($detail !== '') {
            $messages[] = $detail;
        }

        if (($issue->code ?? null) === 'duplicate' || ($responsecode === 400 && strpos($detail, 'RuleNumber: 20002') !== false)) {
            $isDuplicate = true;
        }
    }
}

if ($isDuplicate) {
    [$lookup, $existing] = $this->resourceRecovery->findServiceRequest($body);
    $lookupStatus = $lookup->getStatusCode();
    if ($lookupStatus === 429) {
        $this->setRateLimitResult($lookup, $result);
        $batchResults[] = $result;
        break;
    }

    $result['upstream_status'] = $lookupStatus;
    if ($existing === null) {
        $result['status']  = 'Check Failed';
        $result['message'] = 'ServiceRequest belum ditemukan secara unik dengan Encounter, pasien, dan identifier yang sama. HTTP pencarian ' . $lookupStatus . '.';
        $batchResults[] = $result;
        continue;
    }

    $resource = $existing;
    $responsecode = $lookupStatus;
}

if ($responsecode < 200 || $responsecode >= 300 || ($resource->resourceType ?? null) !== 'ServiceRequest' || empty($resource->id)) {
    $detail = implode(' | ', $messages);
    $result['status']  = 'Upstream Error';
    $result['message'] = 'Pengiriman ServiceRequest gagal. HTTP ' . $responsecode . '.' . ($detail !== '' ? ' ' . substr($detail, 0, 150) : '');
    $batchResults[] = $result;
    continue;
}
```

### Penyimpanan log resource

- Pada tabel log ImagingStudy (`SR01_SATUSEHAT_TRANS_IMAGINGSTUDY`), gunakan `JENIS = '1'` untuk `ImagingStudyRAD`. Identifier menggunakan accession number `SR01_WORKLIST_RAD_DT.TRANS_RAD`. Modality berasal dari `SR01_SATUSEHAT_MAPPING_RAD.MODALITY_CODE`.

- Gunakan `JENIS = '6'` untuk Observation `RJ_TTV_SUHU`, baik pada filter log model maupun penyimpanan log.

- Tetapkan `JENIS` sebagai nomor urut pembeda fungsi pengiriman dalam masing-masing tabel log resource. Setiap fungsi layanan pada resource yang sama memiliki nilai `JENIS` yang berbeda agar asal data dapat ditelusuri. Untuk fungsi baru, gunakan nomor berikutnya setelah nilai terbesar yang sudah dialokasikan pada tabel log resource tersebut dan catat pemetaan fungsi ke `JENIS` dalam aturan ini. Pertahankan pemetaan yang sudah digunakan oleh data lama. Gunakan nilai yang konsisten pada filter deduplikasi model, penyimpanan log, dan penelusuran hasil. Nilai `JENIS` resource upstream mengikuti pemetaan resource upstream tersebut, sedangkan nilai log resource yang sedang dikirim mengikuti fungsi pengirimannya.

- Pada tabel log Observation (`SR01_SATUSEHAT_TRANS_OBSERVATION`), gunakan `JENIS = '1'` untuk hasil radiologi, `JENIS = '2'` untuk `RJ_TTV_NADI`, `JENIS = '3'` untuk `RJ_TTV_PERNAPASAN`, `JENIS = '4'` untuk `RJ_TTV_SISTOL`, dan `JENIS = '5'` untuk `RJ_TTV_DIASTOL`. Gunakan nilai yang sama pada filter log di query model dan saat memanggil `saveResource()`.

- Pada tabel log Encounter (`SR01_SATUSEHAT_TRANS_ENCOUNTER`) dan Condition (`SR01_SATUSEHAT_TRANS_CONDITION`), gunakan `JENIS = '1'` untuk rawat jalan, `JENIS = '2'` untuk IGD, dan `JENIS = '3'` untuk rawat inap. Gunakan pemetaan yang sama pada filter query model dan saat menyimpan log melalui `saveResource()` atau `saveBundle()`.

- Pada tabel log NutritionOrder (`SR01_SATUSEHAT_TRANS_NUTRITIONORDER`), gunakan `JENIS = '1'` untuk pengiriman makan pagi rawat inap (`makanpagi_ri`). Gunakan identifier `PASIEN_ID-EPISODE_ID-TRANS_ID` pada payload dan filter log. Ambil `PASIEN_ID` dan `EPISODE_ID` dari log Encounter serta `TRANS_ID` dari verifikasi dietisien.
- Untuk fungsi NutritionOrder rawat inap lainnya, gunakan `JENIS = '2'` untuk `SNACK_PAGI`, `JENIS = '3'` untuk `MAKAN_SIANG`, `JENIS = '4'` untuk `SNACK_SORE`, `JENIS = '5'` untuk `MAKAN_MALAM`, dan `JENIS = '6'` untuk `SNACK_MALAM`. Tambahkan nama kolom pada identifier dengan format `PASIEN_ID-EPISODE_ID-TRANS_ID-NAMA_KOLOM`. Gunakan identifier dan `JENIS` yang sama pada payload atau penyimpanan log dan pada filter deduplikasi sesuai field masing-masing.

- Untuk `ServiceRequest`, gunakan `JENIS = '1'` untuk order radiologi dan `JENIS = '2'` untuk order laboratorium. Gunakan nilai yang sama saat memeriksa log pengiriman di query model dan saat memanggil `saveResource()`.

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

### Format hasil

- Tulis setiap field hasil pada satu baris. Letakkan seluruh penugasan, termasuk ekspresi ternary, pada baris yang sama. Gunakan aturan format payload untuk tag atau key dalam array bersarang.
- Gunakan array asosiatif untuk hasil setiap item. Isi setiap field dengan penugasan per key seperti pada contoh. `status` berisi kode hasil, `message` berisi pesan yang dapat dibaca, dan `upstream_status` berisi status HTTP dari layanan upstream atau `null` jika statusnya tidak tersedia.
- Selalu reset variabel sementara dengan `$result = [];` sebelum mengisi hasil baru. Dalam `foreach`, letakkan reset di awal setiap iterasi, sebelum validasi atau pemanggilan API.
- Satu respons boleh memuat satu atau lebih objek hasil. Untuk batch, simpan setiap objek sebagai satu elemen di daftar `results`. Setiap elemen memiliki ketiga field standar yang sama, termasuk saat status antaritem berbeda.

```php
return $this->response->setJSON([
    'results' => $batchResults,
]);
```



