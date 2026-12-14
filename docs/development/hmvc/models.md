# Models HMVC

Simpan `app/Modules/<Modul>/Models/Model<Controller>.php` dalam namespace `App\Modules\<Modul>\Models` saat fitur membutuhkan data.

- Method pengambilan data pada model modul HMVC menggunakan pola `getData<namaData>`, misalnya ModelModules::getDatacatalog(). Controller memanggil nama method tersebut secara eksplisit. Nama kelas model tetap Model<Controller>; nama method endpoint controller harus sama dengan method model, misalnya `Modules::getDatacatalog()` dan `ModelModules::getDatacatalog()`. Aturan penamaan ini tidak mengganti konvensi khusus model REST API SATUSEHAT.

- Simpan query khusus modul di model modul terkait. Model bersama lintas modul dapat tetap berada di `app/Models/` sesuai fungsi yang sudah ada.
- Gunakan parameter binding untuk nilai dinamis dan ambil hanya kolom yang diperlukan. Model mengembalikan data; jangan menghasilkan HTML atau membaca parameter request di model.
- Agen hanya boleh menjalankan operasi baca database. Jangan mengeksekusi perubahan data, skema, migration, seeder, atau pengujian yang menulis database. Perubahan kode dan persiapan SQL boleh dilakukan; eksekusi perubahan database dilakukan pengguna.

## Penulisan query model

- Satu method memiliki satu tujuan pengambilan data, parameter eksplisit, dan SQL utuh dalam variabel `$query`. Jangan menambahkan pembentuk SQL generik untuk operasi sederhana.
- Tulis keyword SQL dengan huruf kapital dan susun SELECT, FROM, JOIN, ON, WHERE, ORDER BY pada baris terpisah. Kolom SELECT ditulis satu per baris; gunakan alias tabel A, B, C sesuai kebutuhan dan alias hasil yang jelas.
- Tulis relasi JOIN secara eksplisit. Pilih INNER/LEFT JOIN sesuai kebutuhan data HMVC; larangan LEFT JOIN khusus SATUSEHAT tidak diperluas ke HMVC.
- Gunakan binding `?` atau named binding untuk nilai parameter. Jangan menggabungkan input pengguna ke string SQL. Jangan menyalin query lama yang rentan SQL injection.
- Jalankan `$recordset = $this->db->query($query, $bindings);` lalu kembalikan hasil CI4 dengan `getResult()` untuk objek atau `getResultArray()` untuk array, sesuai kontrak pemanggil. Jangan memakai result()/row() CI3. Jangan mengubah bentuk hasil yang sudah dipakai tanpa memperbarui pemanggil.
- Pertahankan filter bisnis, kardinalitas, dan pengurutan. Normalisasi tampilan, penyaringan presentasi, atau pemetaan nama boleh ditempatkan di controller; perhitungan/agregasi data besar dilakukan di SQL/model.
- Model tidak membaca request, menghasilkan HTML, atau mengembalikan respons HTTP. Agen tetap hanya boleh mengeksekusi operasi baca database.

```php
public function getDatacatalog(string $location, string $source): array
{
    $query = <<<'SQL'
        SELECT
            A.MODULES_ID,
            A.MODULES_NAME,
            A.MODULES_HEADER_ID,
            A.PARENT,
            A.PACKAGE,
            A.DEF_CONTROLLER,
            A.ICON,
            A.AKTIF
        FROM SR01_GEN_MODULES_MS A
        WHERE A.LOKASI_ID = ?
            AND A.SOURCECODE = ?
        ORDER BY A.URUT, A.MODULES_ID
        SQL;

    $recordset = $this->db->query($query, [$location, $source]);
    if ($recordset === false) {
        throw new RuntimeException('Query katalog menu gagal.');
    }

    return $recordset->getResultArray();
}
```

Contoh hanya menunjukkan gaya penulisan; filter lokasi dan akses mengikuti kebutuhan fitur sebenarnya.

Lihat [ModelModules.php](../../../app/Modules/Developer/Models/ModelModules.php) untuk query katalog yang juga menampilkan modul nonaktif.

[Panduan HMVC](hmvc.md)
