# Aturan pengembangan Interoperabilitas SATUSEHAT

Ikuti panduan sesuai bagian yang diubah. Jika pekerjaan mencakup beberapa bagian, baca semua panduan terkait sebelum mengubah kode.

## Aturan umum

- Batasi perubahan pada permintaan pengguna. Pertahankan autentikasi, otorisasi, filter bisnis, dan kontrak yang masih digunakan.
- Agen hanya boleh membaca database di semua lingkungan. Jangan menjalankan operasi yang mengubah data, skema, hak akses, atau konfigurasi, termasuk melalui endpoint, migration, seeder, job, atau pengujian dengan rollback. Gunakan mock tanpa koneksi database untuk menguji alur tulis. Agen boleh menyiapkan skrip perubahan untuk dijalankan pengguna.
- Gunakan CodeIgniter 4, indentasi empat spasi, dan hanya impor kelas yang digunakan. Tulis kondisi `if` dan `elseif` beserta kurung pembuka pada satu baris. Tulis setiap pernyataan dalam blok pada baris tersendiri.
- Gunakan bahasa Indonesia dan identitas Interoperabilitas SATUSEHAT untuk antarmuka. Pertahankan identitas sistem saat mengadaptasi referensi.

## Modular HMVC

- Gunakan class bawaan Bootstrap 5 dan template Metronic untuk layout, grid, jarak, tipografi, form, tombol, dropdown, modal, tabel, dan tampilan responsif. Ikuti [aturan class antarmuka HMVC](docs/development/hmvc/css.md#class-bootstrap-5-dan-metronic).
- Class tambahan hanya digunakan untuk kebutuhan yang belum dipenuhi class bawaan atau penyesuaian palet bersama. Hindari membuat ulang komponen atau utility Bootstrap dan Metronic. Jika panduan komponen menetapkan ukuran tertentu, pilih class bawaan yang sesuai terlebih dahulu.

Ikuti [struktur HMVC dan pola Analisadata](docs/development/hmvc/hmvc.md) untuk fitur halaman. Daftarkan metode HTTP dan target controller di [Routes.php](app/Config/Routes.php).

| Panduan wajib | Aturan utama |
| --- | --- |
| [Controllers](docs/development/hmvc/controllers.md) | Turunkan dari `BaseController`. Inisialisasi model bertipe `$md` sekali. Pisahkan `index()` untuk halaman dan `getData<namaData>()` untuk data dengan nama yang sama seperti method model. Periksa akses di keduanya. |
| [Models](docs/development/hmvc/models.md) | Gunakan `Model<Controller>` dan `getData<namaData>()`. Tulis SQL utuh dalam `$query`, satu kolom per baris, gunakan binding dan kembalikan hasil `$recordset` melalui API CI4. |
| [Views](docs/development/hmvc/views.md) | Gunakan `v_<Controller>.php` dan layout bersama. Deklarasikan `@var`, siapkan nilai cadangan, dan escape nilai dinamis sesuai konteks. Simpan markup hasil dan ID unik di view. |
| [Script](docs/development/hmvc/script.md) | Simpan fungsi bernama di `public/assets/js/<package>/<halaman>.js`. Ambil URL dari view. Jangan merakit ulang halaman di JavaScript. |
| [AJAX](docs/development/hmvc/ajax.md) | Gunakan `$.ajax()` dan [standar beforeSend](docs/development/hmvc/ajax.md#standar-beforesend). Tampilkan SweetAlert, kosongkan hasil, atur `aria-busy`, dan pulihkan kontrol setelah selesai. Cegah respons lama menimpa hasil terbaru. |
| [CSS](docs/development/hmvc/css.md) | Gunakan aset bersama. CSS khusus halaman di `public/assets/css/<package>/<halaman>.css` hanya untuk permintaan eksplisit. |

### Sesi HMVC

- Gunakan [HmvcSession](app/Libraries/HmvcSession.php) sebagai filter rute wajib untuk halaman privat (`hmvcSession`) dan endpoint data privat (`hmvcSession:json`). Ikuti [panduan sesi](docs/development/hmvc/controllers.md#sesi-hmvc).
- Jangan mengulang pemeriksaan `user_id` dan pengalihan login di controller. Pertahankan pemeriksaan izin khusus fitur. Rute publik dan REST API SATUSEHAT tetap mengikuti aturan akses masing-masing.

### Format sederhana endpoint data HMVC

Baca dan validasi parameter, panggil model, lalu kembalikan `setJSON()` dengan `responCode`, `responHead`, `responDesc`, dan `responResult`. Gunakan `00` untuk hasil tersedia dan `01` dengan `[]` untuk hasil kosong. Tangani kegagalan secara terpisah. Ikuti [kontrak dan contoh controller](docs/development/hmvc/controllers.md#respons-data). Ikuti [pola Developer Modules](docs/development/hmvc/hmvc.md#developer-modules). Untuk endpoint daftar, gunakan `$json['responResult'] = $result;` langsung dari model. Simpan template di view dan render array secara aman di JavaScript.

## REST API

- Dilarang menggunakan `ROWID` dan `ROW_NUMBER()` dalam query model. Pembatasan hasil hanya menggunakan `FETCH FIRST ... ROWS ONLY` setelah `ORDER BY` sesuai kebutuhan query. Ikuti [panduan query SATUSEHAT](docs/development/restapi/restapi.md#penulisan-query-model-satusehat).

Untuk setiap perubahan integrasi SATUSEHAT, buka [Playbook resmi Kemenkes](https://satusehat.kemkes.go.id/platform/docs/id/playbook/) dan pilih modul layanan yang dikerjakan. Cocokkan operasinya dengan contoh di [koleksi Postman lokal](public/assets/collection/). Jika contoh berbeda dari panduan resmi yang berlaku, ikuti panduan resmi dan catat perbedaannya. Rincian penggunaan kedua sumber ada di [panduan referensi integrasi](docs/development/restapi/restapi.md#referensi-integrasi-satusehat).

Sebelum membuat atau mengubah integrasi SATUSEHAT dan runner di `nodejs/`, wajib baca dan ikuti [aturan REST API SATUSEHAT](docs/development/restapi/restapi.md). Panduan ini mencakup query model, controller, pemrosesan batch, payload FHIR, respons upstream, pemulihan duplikat, log, dan format hasil.

## Antarmuka dan aset bersama

- Baca [indeks desain](docs/design/README.md) dan panduan komponen terkait. Cocokkan dengan [Developer → Component](http://localhost/interoperabilitas/developer/component). Buat hanya komponen, variasi, CSS, dan interaksi yang diminta. Setiap komponen wajib memiliki panduan di `docs/design/`.
- Simpan JavaScript bersama di `public/assets/js/root/` dan CSS bersama di `public/assets/css/root/`. Template memuat `general/` sebelum `components/` lalu aset halaman. Hindari pemuatan ganda dan gaya atau skrip inline.
- Ikuti [palet](docs/design/palette.md) dan gunakan variabel [template-colors.css](public/assets/css/root/general/template-colors.css) untuk warna normal, hover, fokus, aktif, dan terpilih. Simpan CSS per komponen di `public/assets/css/root/components/`.
- Ikuti padding, margin, gap, dan breakpoint komponen. Sejajarkan header dan body tanpa garis pemisah. Periksa desktop dan ponsel.
- [Card](docs/design/card.md) dan [kartu tabel](docs/design/table-card.md) memakai judul `1.1rem` bobot 600 warna `var(--app-primary)` dan deskripsi `.85rem` bobot 400 warna `#48656d` dengan jarak atas 6 px. Letakkan [pencarian](docs/design/search.md) di kanan bila konten dapat dicari.
- Pada `thead` dan `tbody`, gunakan `ps-3` di kolom pertama dan `pe-3` di kolom terakhir. Ratakan aksi terakhir dengan `text-end`. Pertahankan kelas saat tabel digambar ulang dan ikuti [tampilan kosong](docs/design/table-card.md#tampilan-wajib-saat-data-kosong).
- Gunakan panduan [filter](docs/design/filter-card.md), [Select2](docs/design/select2.md), [pemilih tanggal dan waktu](docs/design/datetime-picker.md), [tombol](docs/design/button.md), [kelompok tombol](docs/design/button-group.md), dan [banner](docs/design/banner.md) sesuai kebutuhan.

## Aturan UI/UX modal

- Layout field modal wajib memakai grid Bootstrap `row g-4` dan pembungkus `col-*` yang mudah diatur. Gunakan `col-12` untuk field penuh serta `col-12 col-sm-6` untuk dua kolom responsif sesuai [panduan modal](docs/design/modal.md).

- Gunakan [acuan visual formulir modal](docs/design/modal.md#acuan-visual-formulir-modal) dari contoh pengguna untuk susunan field penuh dan berpasangan, input berlatar lembut, teks bantuan, serta footer Batal dan Simpan perubahan. Sesuaikan field dengan kebutuhan fitur.

- Rancang modal sesuai kebutuhan konten dan tugas pengguna. Ikuti [panduan modal](docs/design/modal.md#ukuran-dan-tata-letak-uiux) untuk ukuran modal-md, grid responsif, tipografi, padding, fokus, validasi, dan tombol aksi. Gunakan [modal.css](public/assets/css/root/components/modal.css) bersama.

## Font antarmuka wajib

- Seluruh antarmuka wajib menggunakan Poppins melalui stylesheet berikut pada head template bersama:

  ```html
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
  ```

- View mandiri wajib menggunakan stylesheet yang sama. Jangan mengimpor atau menetapkan font teks antarmuka lain.
- Judul, deskripsi, tabel, input, Select2, date-time picker, tombol, serta komponen lainnya harus mewarisi Poppins dari template. Jangan memuat stylesheet font berulang pada setiap komponen.
- Font khusus ikon tetap digunakan untuk ikon sesuai pustakanya.

- Modal modul wajib mengikuti [panduan modal](docs/design/modal.md), disimpan di app/Modules/<Modul>/Modal/ dan disertakan sekali oleh layout dashboard-light-aside.php pada rute terkait sebelum script.php.

- Dropdown Actions wajib mengikuti [panduan dropdown](docs/design/button.md#dropdown-actions), memakai class Bootstrap, ikon di kiri, teks teal, dan latar teal lembut saat hover atau fokus.
