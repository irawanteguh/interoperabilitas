# Controllers HMVC

Simpan `app/Modules/<Modul>/Controllers/<Controller>.php` dalam namespace `App\Modules\<Modul>\Controllers`. Samakan kapitalisasi nama kelas dan file.

- Turunkan controller halaman dari `App\Controllers\BaseController`.
- Controller membaca dan memvalidasi parameter request, memanggil model, menyiapkan data view, lalu mengembalikan respons HTML atau JSON.
- Tempatkan query database di model. Jangan menulis SQL atau markup halaman yang panjang di controller.
- Gunakan layout bersama di `app/Views/template/` untuk membungkus view modul. Jangan menggandakan head, header, sidebar, footer, atau pemuatan aset.

## Struktur dan controller

- Pertahankan struktur proyek CI4: `app/Modules/<Modul>/Controllers`, `Models`, `Views`, serta `public/assets/js/<package>/<halaman>.js`.
- Ikuti penamaan CI4 yang sudah disepakati: controller `Modules`, model `ModelModules`, view `v_Modules.php`. Jangan menyalin kapitalisasi nama file lama secara otomatis.
- Deklarasikan properti model bertipe dengan nama `$md` dan inisialisasi sekali pada constructor. Turunkan controller dari BaseController. Jangan memanggil constructor CI3 atau memakai load->model.
- `index()` hanya menyiapkan halaman dan pilihan awal. Method `loadcombobox()` dapat menyiapkan data pilihan bila dibutuhkan; buat protected/private jika hanya dipakai internal. Markup option dibuat di view dengan escaping.
- Endpoint data sederhana membaca parameter, memanggil `$this->md->getData<namaData>(...)`, lalu mengisi `$json` dan mengembalikan `setJSON()`.
- Gunakan `responCode`, `responHead`, `responDesc`, dan `responResult` sesuai aturan endpoint data HMVC. Jangan mencampur render layout dengan endpoint data. Tetap periksa akses dan validasi parameter di endpoint.

## Sesi HMVC

[HmvcSession](../../../app/Libraries/HmvcSession.php) menjalankan filter sebelum controller. Alias terdaftar di [Filters.php](../../../app/Config/Filters.php). Pasang filter pada setiap rute privat di [Routes.php](../../../app/Config/Routes.php).

- Halaman memakai `['filter' => 'hmvcSession']`. Jika sesi tidak valid, arahkan ke `auth/login`.
- Endpoint data memakai `['filter' => 'hmvcSession:json']`. Jika sesi tidak valid, kembalikan HTTP 401 dengan JSON HMVC, termasuk saat URL dibuka langsung.
- Gunakan `HmvcSession::userId()` atau `HmvcSession::accountName()` bila fitur membutuhkan identitas. Jangan menyalin validasi sesi ke controller. Otorisasi khusus fitur tetap wajib.
- Jangan memasang filter ini pada login, halaman publik, atau integrasi REST API SATUSEHAT.

## Rute halaman dan data

- Untuk halaman berbasis AJAX, setelah filter sesi lolos, index() hanya merender layout serta view awal. Jangan menggabungkan respons halaman dan data berdasarkan isAJAX() dalam index().
- Gunakan method terpisah `getData<namaData>()` dengan nama yang sama seperti method model untuk membaca parameter, memanggil model, menyiapkan data, dan mengembalikan JSON. Lindungi endpoint dengan filter sesi tersendiri dan periksa izin fitur.
- Daftarkan rute GET halaman dan data secara eksplisit, misalnya developer/modules → Modules::index dan developer/modules/get-data → Modules::getDatacatalog.
- Untuk daftar lokal, panggil endpoint sekali saat halaman dibuka. Kirim parameter hanya bila dibutuhkan model. Pencarian lokal seperti `q` pada Modules ditangani JavaScript.

## Respons data

| Hasil | responCode | responHead | responDesc | responResult |
| --- | --- | --- | --- | --- |
| Ada data | `00` | `success` | Data Ditemukan | Array hasil model `$result` |
| Kosong | `01` | `info` | Data Tidak Ditemukan | `[]` |

Bedakan hasil kosong dari sesi berakhir atau gangguan server. Gunakan status HTTP yang sesuai dan pesan aman. Sesuaikan kontrak bersama [pemanggil AJAX](ajax.md). Lihat [Modules.php](../../../app/Modules/Developer/Controllers/Modules.php).

### Contoh respons daftar

Gunakan hasil model langsung tanpa helper pembentuk katalog, render view, atau `try/catch` lokal yang hanya mengulang penanganan exception framework. Nilai lokasi dan sumber berikut khusus Modules.

```php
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
```

[Panduan HMVC](hmvc.md)
