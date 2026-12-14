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

## Rute halaman dan data

- Untuk halaman berbasis AJAX, index() hanya memeriksa akses dan merender layout serta view awal. Jangan menggabungkan respons halaman dan data berdasarkan isAJAX() dalam index().
- Gunakan method terpisah getData() untuk membaca parameter, memanggil model, menyiapkan data, dan mengembalikan JSON. Endpoint data wajib memeriksa autentikasi serta otorisasi sendiri.
- Daftarkan rute GET halaman dan data secara eksplisit, misalnya developer/modules → Modules::index dan developer/modules/get-data → Modules::getData.
- JavaScript package memanggil endpoint data saat halaman dibuka dan saat filter berubah; tangani loading, hasil kosong, pembatalan request lama, dan error. Markup hasil tetap berada pada view partial, query di model.

## Respons data

| Hasil | responCode | responHead | responDesc | responResult |
| --- | --- | --- | --- | --- |
| Ada data | `00` | `success` | Data Ditemukan | Array data atau HTML dari view sesuai kontrak |
| Kosong | `01` | `info` | Data Tidak Ditemukan | `[]` |

Bedakan hasil kosong dari sesi berakhir atau gangguan server. Gunakan status HTTP yang sesuai dan pesan aman. Sesuaikan kontrak bersama [pemanggil AJAX](ajax.md). Lihat [Modules.php](../../../app/Modules/Developer/Controllers/Modules.php).

### Contoh respons daftar

Contoh ini mengasumsikan akses dan parameter periode sudah divalidasi.

```php
public function datakunjunganigd(): ResponseInterface
{
    $periode = $this->request->getPost('selectperiode');
    $result = $this->md->getDatakunjunganigd($periode);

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
