# AGENTS.md — Interoperabilitas SATUSEHAT

## 1. Identitas dan tujuan pengembangan

Project **Interoperabilitas SATUSEHAT** menggunakan CodeIgniter 4, Modular HMVC, Bootstrap 5, Metronic, dan integrasi SATUSEHAT berbasis FHIR.

Seluruh pengembangan wajib mengutamakan:

- Ketepatan fungsi dan aturan bisnis.
- Keamanan sistem dan data.
- Konsistensi arsitektur modular.
- UI/UX modern, profesional, intuitif, dan responsif.
- Penggunaan kembali komponen yang tersedia.
- Efisiensi token, konteks, dan waktu analisis.
- Maintainability, scalability, dan performance.

Gunakan bahasa Indonesia untuk antarmuka dan komunikasi pengembangan. Pertahankan identitas Interoperabilitas SATUSEHAT.

---

## 2. Context Management & Token Efficiency

### 2.1. Analisis berdasarkan ruang lingkup

Sebelum mengubah kode:

1. Identifikasi tujuan permintaan.
2. Identifikasi modul dan fitur yang terdampak.
3. Tentukan jenis pekerjaan: UI/UX, HMVC, REST API, SQL, JavaScript, CSS, atau runner.
4. Baca hanya panduan dan file yang relevan.
5. Identifikasi pola implementasi yang sudah tersedia.
6. Lakukan perubahan dengan ruang lingkup terkecil yang memenuhi kebutuhan.

Jangan membaca seluruh project apabila pekerjaan hanya mencakup satu modul, halaman, komponen, atau method.

### 2.2. Strategi pencarian

Prioritaskan pencarian berdasarkan:

- Nama modul.
- Nama controller.
- Nama model.
- Nama method.
- Nama route.
- Nama komponen.
- Nama tabel atau kolom.
- Nama file yang disebutkan pengguna.

Gunakan targeted search seperti `rg`, `rg --files`, atau fasilitas pencarian yang tersedia.

Jangan melakukan recursive scan terhadap seluruh project tanpa kebutuhan yang jelas.

### 2.3. Direktori yang diabaikan

Secara default, jangan membaca atau memindai:

- `vendor/`
- `node_modules/`
- `.git/`
- `writable/cache/`
- `writable/session/`
- `writable/uploads/`
- Direktori backup.
- Database dump.
- File binary.
- File minified.
- Aset pihak ketiga yang tidak relevan.
- File hasil build atau generated files.

Buka direktori tersebut hanya apabila diperlukan secara langsung untuk menyelesaikan masalah.

### 2.4. Akses log dan troubleshooting

Agen diperbolehkan membaca `writable/logs/` untuk melakukan debugging, troubleshooting, dan root cause analysis.

Pemeriksaan log dilakukan apabila terdapat:

- HTTP Error 500 atau kegagalan aplikasi.
- PHP Exception, Warning, atau Fatal Error.
- Kegagalan query atau koneksi database.
- Kegagalan REST API SATUSEHAT.
- Kegagalan AJAX atau respons endpoint.
- Kegagalan autentikasi dan sesi.
- Kegagalan runner, scheduler, atau batch processing.
- Permintaan investigasi dari pengguna.

Untuk menjaga efisiensi token:

- Prioritaskan file log terbaru atau sesuai waktu kejadian.
- Gunakan `rg`, `tail`, atau pencarian terarah berdasarkan timestamp, error code, endpoint, controller, dan pesan kesalahan.
- Mulai dengan membaca 50–100 baris terakhir apabila waktu kejadian tidak diketahui.
- Perluas pembacaan hanya apabila informasi belum mencukupi.
- Jangan membaca seluruh file log berukuran besar tanpa kebutuhan.
- Korelasikan error dengan modul, method, query, dan source code terkait.
- Identifikasi akar masalah sebelum melakukan perubahan kode.
- Hindari perubahan berdasarkan asumsi apabila informasi log tersedia.
- Jangan mengulang pembacaan log yang sama apabila tidak terdapat perubahan.

Akses log bersifat **read-only**. Agen dilarang menghapus, mengosongkan, memodifikasi, atau merotasi file log.

Jangan menampilkan credential, token, API key, NIK, identitas pasien, atau informasi medis sensitif dari log dalam respons.

Jika log tidak tersedia atau tidak mencukupi, lanjutkan investigasi secara terarah melalui source code dan sampaikan keterbatasannya.

---

## 3. Task Routing & Documentation

Gunakan dokumentasi berdasarkan jenis pekerjaan.

| Jenis pekerjaan | Panduan yang dibaca |
|---|---|
| Halaman HMVC | `docs/development/hmvc/hmvc.md` |
| Controller | `docs/development/hmvc/controllers.md` |
| Model dan SQL HMVC | `docs/development/hmvc/models.md` |
| View | `docs/development/hmvc/views.md` |
| JavaScript | `docs/development/hmvc/script.md` |
| AJAX | `docs/development/hmvc/ajax.md` |
| CSS HMVC | `docs/development/hmvc/css.md` |
| REST API SATUSEHAT | `docs/development/restapi/restapi.md` |
| Runner Node.js | `docs/development/restapi/restapi.md` |
| UI/UX dan komponen | `docs/design/README.md` dan panduan komponen terkait |
| Palet warna | `docs/design/palette.md` |
| Modal | `docs/design/modal.md` |
| Card | `docs/design/card.md` |
| Tabel | `docs/design/table-card.md` |
| Filter | `docs/design/filter-card.md` |
| Select2 | `docs/design/select2.md` |
| Date-time picker | `docs/design/datetime-picker.md` |
| Tombol dan dropdown | `docs/design/button.md` |
| Button group | `docs/design/button-group.md` |
| Banner | `docs/design/banner.md` |
| Search | `docs/design/search.md` |

Jika pekerjaan mencakup beberapa bagian, baca seluruh panduan yang relevan sebelum melakukan perubahan.

Periksa `AGENTS.md` tambahan pada direktori modul apabila tersedia.

Jangan mengarang struktur, method, konfigurasi, atau aturan yang belum diverifikasi dari project.

---

## 4. Aturan umum pengembangan

- Gunakan CodeIgniter 4 dan arsitektur project yang sudah tersedia.
- Batasi perubahan sesuai permintaan pengguna.
- Pertahankan autentikasi, otorisasi, validasi, filter bisnis, dan kontrak yang masih digunakan.
- Jangan melakukan refactoring di luar ruang lingkup.
- Jangan mengubah nama route, method, parameter, atau struktur respons tanpa kebutuhan yang jelas.
- Jangan menambahkan dependency apabila kebutuhan dapat dipenuhi menggunakan dependency yang tersedia.
- Jangan membuat helper, service, library, atau komponen baru apabila implementasi yang sesuai sudah tersedia.
- Jangan mengubah konfigurasi environment tanpa persetujuan pengguna.
- Jangan mengekspos credential, token, API key, atau informasi pasien.
- Gunakan indentasi empat spasi.
- Impor hanya kelas yang digunakan.
- Tulis kondisi `if` dan `elseif` beserta kurung pembuka pada satu baris.
- Tulis setiap pernyataan dalam blok pada baris tersendiri.
- Jangan meninggalkan placeholder, dummy implementation, atau kode yang tidak digunakan.
- Pertahankan perubahan pengguna yang sudah ada pada working tree.

---

## 5. Database Safety — Mandatory Read Only

Agen hanya diperbolehkan membaca database pada seluruh lingkungan.

Dilarang menjalankan operasi yang mengubah:

- Data.
- Struktur tabel.
- Skema database.
- Index.
- Hak akses.
- Konfigurasi database.
- Sequence.
- Stored procedure atau database object lainnya.

Larangan berlaku terhadap operasi langsung maupun tidak langsung melalui:

- SQL.
- Endpoint.
- Migration.
- Seeder.
- Job.
- Scheduler.
- Runner.
- Stored procedure.
- Pengujian dengan rollback.

Jangan menjalankan query atau fungsi yang memiliki efek samping terhadap database.

Gunakan mock tanpa koneksi database untuk menguji alur tulis.

Agen diperbolehkan menyiapkan kode aplikasi dan skrip perubahan database untuk ditinjau serta dijalankan sendiri oleh pengguna.

Jangan mengirim request integrasi yang mengubah data pada sistem eksternal saat melakukan pengujian.

---

## 6. Modular HMVC

Ikuti struktur HMVC dan pola Analisadata pada:

`docs/development/hmvc/hmvc.md`

Daftarkan metode HTTP dan target controller di:

`app/Config/Routes.php`

Gunakan struktur dan konvensi modul yang sudah tersedia.

Jangan membuat arsitektur paralel.

### 6.1. Controller

Ikuti `docs/development/hmvc/controllers.md`.

- Turunkan controller dari `BaseController`.
- Inisialisasi model bertipe `$md` sekali.
- Gunakan `index()` untuk halaman.
- Gunakan `getData<namaData>()` untuk endpoint data.
- Nama method data harus sesuai dengan method model.
- Pertahankan pemeriksaan izin pada halaman dan endpoint data.
- Validasi parameter sebelum memanggil model.
- Jangan menempatkan SQL di controller.
- Jangan menempatkan markup HTML hasil di controller.
- Pisahkan penanganan hasil kosong dan kegagalan.

### 6.2. Model

Ikuti `docs/development/hmvc/models.md`.

- Gunakan nama `Model<Controller>`.
- Gunakan method `getData<namaData>()`.
- Tulis SQL utuh dalam variabel `$query`.
- Tulis satu kolom SELECT per baris.
- Gunakan binding parameter.
- Simpan hasil dalam `$recordset`.
- Kembalikan hasil menggunakan API CodeIgniter 4.
- Hindari query berulang dan N+1 query.
- Ambil hanya kolom yang dibutuhkan.
- Pertahankan filter bisnis.
- Jangan mengubah semantik hasil query hanya untuk menyederhanakan SQL.

### 6.3. View

Ikuti `docs/development/hmvc/views.md`.

- Gunakan nama `v_<Controller>.php`.
- Gunakan layout bersama.
- Deklarasikan `@var`.
- Siapkan nilai cadangan.
- Escape nilai dinamis sesuai konteks.
- Simpan markup, template hasil, dan ID unik di view.
- Jangan menempatkan query atau logika bisnis di view.
- Jangan menduplikasi komponen yang sudah tersedia.

### 6.4. JavaScript

Ikuti `docs/development/hmvc/script.md`.

Simpan JavaScript halaman pada:

`public/assets/js/<package>/<halaman>.js`

- Gunakan fungsi bernama.
- Ambil URL endpoint dari view.
- Jangan hardcode base URL.
- Jangan merakit ulang struktur halaman di JavaScript.
- Gunakan template markup dari view.
- Render data secara aman.
- Hindari event listener ganda.
- Hindari global variable yang tidak diperlukan.
- Gunakan event delegation apabila sesuai.
- Gunakan komponen dan utility JavaScript yang sudah tersedia.

### 6.5. AJAX

Ikuti `docs/development/hmvc/ajax.md`.

Gunakan `$.ajax()` dan standar `beforeSend`.

- Tampilkan SweetAlert sesuai standar project.
- Kosongkan hasil sebelumnya sesuai panduan.
- Atur `aria-busy`.
- Nonaktifkan kontrol yang dapat menyebabkan request ganda.
- Pulihkan kontrol setelah request selesai.
- Tangani success, empty, error, dan timeout.
- Cegah respons lama menimpa hasil terbaru.
- Hindari request yang tidak diperlukan.
- Gunakan debounce untuk pencarian dinamis apabila relevan.
- Jangan melakukan polling berlebihan.

### 6.6. CSS

Ikuti `docs/development/hmvc/css.md`.

Prioritaskan class Bootstrap 5, Metronic, dan aset bersama.

CSS khusus halaman hanya dibuat apabila diminta secara eksplisit.

Lokasi CSS khusus halaman:

`public/assets/css/<package>/<halaman>.css`

Jangan membuat ulang utility atau komponen yang sudah tersedia.

---

## 7. Sesi dan akses HMVC

Gunakan:

`app/Libraries/HmvcSession.php`

Filter wajib:

- Halaman privat: `hmvcSession`
- Endpoint data privat: `hmvcSession:json`

Ikuti panduan sesi pada:

`docs/development/hmvc/controllers.md#sesi-hmvc`

- Jangan mengulang pemeriksaan `user_id` di controller.
- Jangan mengulang pengalihan login di controller.
- Pertahankan pemeriksaan izin khusus fitur.
- Rute publik mengikuti aturan akses masing-masing.
- REST API SATUSEHAT mengikuti mekanisme autentikasi yang berlaku.

---

## 8. Kontrak endpoint data HMVC

Gunakan format respons:

```php
$json = [
    'responCode' => '',
    'responHead' => '',
    'responDesc' => '',
    'responResult' => [],
];

return $this->response->setJSON($json);
```

Ketentuan:

- `00` untuk hasil tersedia.
- `01` untuk hasil kosong dengan `responResult` berupa `[]`.
- Kegagalan ditangani secara terpisah sesuai kontrak project.
- Endpoint daftar menggunakan `$json['responResult'] = $result;` langsung dari model.
- Jangan mengubah nama properti respons.
- Jangan mengubah tipe data tanpa persetujuan.
- Jangan mengembalikan markup HTML untuk menggantikan array data.

Ikuti pola Developer Modules dan panduan respons data controller.

---

## 9. REST API SATUSEHAT

Sebelum mengubah integrasi SATUSEHAT atau runner pada `nodejs/`, wajib membaca:

`docs/development/restapi/restapi.md`

### 9.1. Referensi integrasi

Untuk setiap perubahan integrasi:

1. Identifikasi resource FHIR dan modul pelayanan.
2. Buka Playbook resmi Kemenkes.
3. Pilih panduan modul pelayanan yang relevan.
4. Cocokkan dengan koleksi Postman lokal.
5. Periksa implementasi resource sejenis yang sudah tersedia.
6. Implementasikan sesuai panduan resmi yang berlaku.

Referensi resmi:

https://satusehat.kemkes.go.id/platform/docs/id/playbook/

Koleksi Postman:

`public/assets/collection/`

Jangan membaca seluruh koleksi apabila hanya membutuhkan satu resource.

Jika terdapat perbedaan antara Postman lokal dan panduan resmi, prioritaskan panduan resmi dan catat perbedaannya.

Jika referensi resmi tidak dapat diakses, sampaikan keterbatasan tersebut. Jangan mengklaim kesesuaian yang belum diverifikasi.

### 9.2. Query model SATUSEHAT

- Dilarang menggunakan `ROWID`.
- Dilarang menggunakan `ROW_NUMBER()`.
- Pembatasan hasil hanya menggunakan `FETCH FIRST ... ROWS ONLY`.
- Gunakan `ORDER BY` yang sesuai dengan kebutuhan query.
- Gunakan urutan deterministik apabila tersedia.
- Pertahankan filter environment.
- Pertahankan filter lokasi, status, dan aturan bisnis.
- Pertahankan mekanisme pencegahan duplikasi.
- Gunakan binding parameter.
- Hindari pengambilan data yang tidak diperlukan.
- Jangan mengubah prioritas batch tanpa persetujuan.

### 9.3. Payload dan pemrosesan

Ikuti panduan REST API terkait:

- Payload FHIR.
- Reference resource.
- Identifier.
- Coding dan terminology.
- Format tanggal dan waktu.
- Pemrosesan batch.
- Respons upstream.
- Pemulihan duplikat.
- Error handling.
- Logging.
- Format hasil.

Jangan mengarang kode terminologi, identifier, atau struktur payload.

Jangan mengubah aturan klinis atau mapping tanpa referensi yang valid.

---

## 10. UI/UX Design System

### 10.1. Prinsip desain

Seluruh antarmuka harus mencerminkan sistem interoperabilitas kesehatan yang:

- Modern.
- Profesional.
- Clean.
- Intuitif.
- Konsisten.
- Informatif.
- Responsif.
- Accessible.
- Efisien untuk aktivitas operasional.
- Memiliki visual hierarchy yang jelas.

Gunakan pendekatan modern healthcare enterprise dashboard.

Hindari tampilan generik, dekorasi berlebihan, dan elemen visual yang mengganggu pekerjaan pengguna.

Utamakan usability dibanding dekorasi.

### 10.2. Design reference

Sebelum mengubah antarmuka:

1. Baca `docs/design/README.md`.
2. Baca panduan komponen yang terdampak.
3. Periksa implementasi komponen yang sudah tersedia.
4. Cocokkan dengan Developer → Component.
5. Gunakan pola desain yang konsisten dengan modul.

Referensi komponen:

http://localhost/interoperabilitas/developer/component

Jika halaman referensi tidak dapat diakses, gunakan source code komponen dan dokumentasi lokal.

Jangan membuat design system baru.

### 10.3. Component-first development

Gunakan urutan prioritas berikut:

1. Komponen internal yang sudah tersedia.
2. Komponen Metronic.
3. Komponen Bootstrap 5.
4. Utility class bawaan.
5. CSS tambahan yang benar-benar diperlukan.

Gunakan class tambahan hanya apabila kebutuhan belum dapat dipenuhi oleh komponen dan utility yang tersedia.

Setiap komponen baru wajib memiliki panduan pada `docs/design/`.

Jangan membuat variasi komponen di luar permintaan.

### 10.4. Visual hierarchy

Setiap halaman harus memiliki hierarki informasi yang jelas.

Prioritaskan:

- Judul halaman.
- Deskripsi singkat.
- Primary action.
- Filter atau pencarian.
- Ringkasan informasi apabila relevan.
- Konten utama.
- Secondary action.
- Informasi tambahan.

Jangan menambahkan KPI card, banner, ilustrasi, grafik, atau elemen dekoratif apabila tidak relevan dengan fungsi halaman.

Gunakan whitespace untuk memisahkan kelompok informasi.

Hindari:

- Terlalu banyak border.
- Shadow berlebihan.
- Gradient berlebihan.
- Nested card yang tidak diperlukan.
- Penggunaan warna aksen yang tidak konsisten.
- Ukuran teks yang terlalu kecil.
- Ikon dekoratif yang tidak memiliki fungsi.
- Terlalu banyak primary button dalam satu area.

### 10.5. Layout dan spacing

- Gunakan grid Bootstrap 5.
- Ikuti padding, margin, gap, dan breakpoint pada panduan komponen.
- Sejajarkan header dan body.
- Jangan menambahkan garis pemisah antara header dan body card.
- Gunakan alignment yang konsisten.
- Hindari ruang kosong yang tidak memiliki tujuan.
- Hindari fixed width yang merusak tampilan responsif.
- Pastikan konten utama mudah dipindai secara visual.
- Gunakan layout yang sesuai dengan volume dan karakteristik data.

### 10.6. Responsive design

Pastikan antarmuka dapat digunakan pada:

- Mobile.
- Tablet.
- Laptop.
- Desktop.
- Wide desktop.

Gunakan breakpoint Bootstrap yang tersedia.

Pada perangkat kecil:

- Susun field menjadi satu kolom apabila diperlukan.
- Pastikan tombol mudah disentuh.
- Hindari horizontal overflow pada halaman.
- Gunakan scroll horizontal hanya pada konten yang memang membutuhkan, seperti tabel lebar.
- Pastikan dropdown, modal, dan filter tetap dapat digunakan.
- Pertahankan informasi dan aksi penting.

Jangan hanya memperkecil tampilan desktop untuk menghasilkan tampilan mobile.

### 10.7. Interaction design

Setiap interaksi harus memiliki feedback yang jelas.

Gunakan state yang relevan:

- Default.
- Hover.
- Focus.
- Active.
- Selected.
- Disabled.
- Loading.
- Success.
- Empty.
- Error.

Pastikan pengguna mengetahui:

- Apa yang sedang diproses.
- Apakah tindakan berhasil.
- Mengapa tindakan gagal.
- Apa tindakan berikutnya.

Gunakan konfirmasi untuk tindakan yang memiliki dampak penting sesuai standar project.

Hindari interaksi yang memerlukan langkah tambahan tanpa manfaat.

### 10.8. Animation & micro-interaction

Gunakan animasi yang modern, halus, dan fungsional.

Prioritaskan:

- Smooth transition.
- Button feedback.
- Hover transition.
- Modal transition.
- Dropdown transition.
- Loading indicator.
- Skeleton loading apabila sesuai dengan standar komponen.
- Subtle content transition.

Gunakan durasi singkat, umumnya 150–300 ms, apabila tidak bertentangan dengan panduan komponen.

Utamakan animasi menggunakan `opacity` dan `transform`.

Hormati `prefers-reduced-motion`.

Hindari:

- Animasi berulang tanpa tujuan.
- Animasi berlebihan pada dashboard.
- Animasi yang menghambat akses data.
- Layout shift.
- Efek parallax yang tidak diperlukan.
- Animasi pada setiap elemen halaman.
- Library animasi tambahan tanpa kebutuhan.

Animasi tidak boleh mengurangi performa atau menghambat pekerjaan pengguna.

### 10.9. Accessibility

- Gunakan semantic HTML.
- Hubungkan label dengan input.
- Gunakan focus indicator yang terlihat.
- Pastikan navigasi keyboard berfungsi.
- Gunakan `aria-label` untuk tombol ikon tanpa teks.
- Gunakan `aria-busy` saat memproses data.
- Gunakan status dan pesan validasi yang mudah dipahami.
- Jangan menggunakan warna sebagai satu-satunya penanda status.
- Pastikan kontras warna memadai.
- Pertahankan aksesibilitas bawaan Bootstrap dan Metronic.
- Gunakan target WCAG 2.2 AA sebagai acuan kualitas.

### 10.10. UX berdasarkan jenis halaman

**Dashboard**

- Prioritaskan informasi penting.
- Gunakan KPI dan visualisasi hanya jika relevan.
- Gunakan label dan satuan yang jelas.
- Hindari grafik yang tidak membantu pengambilan keputusan.

**Data management**

- Prioritaskan pencarian, filter, tabel, dan aksi.
- Gunakan alignment kolom yang konsisten.
- Pertahankan keterbacaan data dengan volume besar.
- Tampilkan kondisi kosong dan kegagalan secara jelas.

**Monitoring integrasi SATUSEHAT**

- Prioritaskan status pengiriman, resource, hasil, dan informasi kegagalan yang memang tersedia.
- Bedakan status berhasil, gagal, pending, dan status lainnya sesuai aturan bisnis.
- Jangan membuat status atau metrik fiktif.
- Jangan mengekspos informasi sensitif dalam pesan kesalahan.

**Formulir**

- Gunakan urutan field yang logis.
- Kelompokkan field yang berkaitan.
- Tampilkan label dan pesan validasi yang jelas.
- Minimalkan input yang tidak diperlukan.
- Pertahankan nilai input ketika validasi gagal apabila memungkinkan.

**Landing page dan login**

- Pertahankan identitas Interoperabilitas SATUSEHAT.
- Gunakan visual modern bertema healthcare technology.
- Gunakan animasi yang proporsional.
- Prioritaskan keterbacaan, kejelasan navigasi, dan akses masuk.
- Jangan menambahkan elemen dashboard pada halaman publik tanpa kebutuhan.

**Error page**

- Gunakan pesan yang jelas dan mudah dipahami.
- Sediakan tindakan pemulihan yang relevan.
- Jangan mengekspos stack trace atau konfigurasi internal.
- Gunakan ilustrasi dan animasi apabila sesuai dengan kebutuhan halaman.

---

## 11. Shared Assets & Design Tokens

### 11.1. Lokasi aset

JavaScript bersama:

`public/assets/js/root/`

CSS bersama:

`public/assets/css/root/`

CSS komponen:

`public/assets/css/root/components/`

Template memuat aset dengan urutan:

1. `general/`
2. `components/`
3. Aset halaman.

Hindari pemuatan aset ganda.

Jangan menggunakan style atau script inline.

### 11.2. Warna

Ikuti:

`docs/design/palette.md`

Gunakan variabel dari:

`public/assets/css/root/general/template-colors.css`

Gunakan design token untuk:

- Warna normal.
- Hover.
- Focus.
- Active.
- Selected.
- Background.
- Border.
- Status.

Jangan membuat palet baru pada setiap halaman.

Hindari hardcoded color apabila token yang sesuai sudah tersedia.

Pertahankan warna khusus yang diwajibkan panduan komponen.

### 11.3. Font wajib

Seluruh antarmuka menggunakan Poppins.

Stylesheet wajib pada head template bersama:

```html
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
```

- View mandiri menggunakan stylesheet yang sama.
- Jangan mengimpor font teks antarmuka lain.
- Seluruh komponen mewarisi Poppins.
- Jangan memuat stylesheet font berulang.
- Font khusus ikon tetap mengikuti pustakanya.

### 11.4. Ikon

- Gunakan pustaka ikon yang sudah tersedia.
- Prioritaskan outline icon yang konsisten.
- Gunakan ukuran dan ketebalan visual yang seragam.
- Pilih ikon berdasarkan fungsi.
- Hindari pencampuran gaya ikon tanpa kebutuhan.
- Jangan menambahkan pustaka ikon baru hanya untuk satu ikon.
- Tombol icon-only wajib memiliki accessible name.

---

## 12. Standar komponen

### 12.1. Card

Ikuti `docs/design/card.md`.

Judul:

- Font size: `1.1rem`.
- Font weight: `600`.
- Color: `var(--app-primary)`.

Deskripsi:

- Font size: `.85rem`.
- Font weight: `400`.
- Color: `#48656d`.
- Margin atas: `6px`.

Sejajarkan header dan body tanpa garis pemisah.

Letakkan pencarian di kanan apabila konten dapat dicari.

### 12.2. Table card

Ikuti `docs/design/table-card.md`.

- Kolom pertama pada `thead` dan `tbody` menggunakan `ps-3`.
- Kolom terakhir menggunakan `pe-3`.
- Kolom aksi terakhir menggunakan `text-end`.
- Pertahankan class ketika tabel dirender ulang.
- Ikuti standar tampilan data kosong.
- Gunakan alignment yang sesuai dengan tipe data.
- Pastikan tabel tetap dapat digunakan pada perangkat kecil.
- Jangan menghilangkan kolom penting hanya untuk mengurangi lebar tabel.

### 12.3. Filter dan search

Ikuti:

- `docs/design/filter-card.md`
- `docs/design/search.md`
- `docs/design/select2.md`
- `docs/design/datetime-picker.md`

Gunakan komponen yang tersedia.

Pastikan filter aktif mudah dikenali.

Hindari filter berlebihan dan request otomatis yang tidak diperlukan.

### 12.4. Button

Ikuti:

- `docs/design/button.md`
- `docs/design/button-group.md`

Gunakan hierarki primary, secondary, dan destructive sesuai fungsi.

Jangan menggunakan primary button untuk seluruh tindakan.

Pertahankan ukuran, spacing, warna, dan ikon yang konsisten.

### 12.5. Dropdown Actions

Ikuti:

`docs/design/button.md#dropdown-actions`

- Gunakan class Bootstrap.
- Ikon berada di kiri.
- Gunakan teks teal.
- Gunakan latar teal lembut saat hover atau focus.
- Pertahankan akses keyboard.
- Jangan menampilkan aksi yang tidak diizinkan.

### 12.6. Modal

Ikuti `docs/design/modal.md`.

Gunakan CSS bersama:

`public/assets/css/root/components/modal.css`

Lokasi modal modul:

`app/Modules/<Modul>/Modal/`

Modal disertakan sekali melalui layout `dashboard-light-aside.php` pada rute terkait sebelum `script.php`.

Layout field wajib menggunakan:

```html
<div class="row g-4">
    <div class="col-12">
        <!-- Full-width field -->
    </div>

    <div class="col-12 col-sm-6">
        <!-- Responsive field -->
    </div>

    <div class="col-12 col-sm-6">
        <!-- Responsive field -->
    </div>
</div>
```

Ketentuan:

- Gunakan ukuran modal sesuai kebutuhan konten.
- Ikuti standar modal-md pada panduan.
- Gunakan input berlatar lembut sesuai acuan.
- Gunakan label dan teks bantuan yang jelas.
- Gunakan footer Batal dan Simpan perubahan untuk formulir pengeditan.
- Sesuaikan label aksi untuk jenis modal lainnya.
- Pertahankan fokus dan navigasi keyboard.
- Tampilkan validasi di lokasi yang relevan.
- Cegah submit ganda.
- Jangan membuat modal terlalu besar untuk konten sederhana.
- Jangan menduplikasi markup modal.

### 12.7. Banner

Ikuti `docs/design/banner.md`.

Gunakan banner hanya untuk informasi yang relevan.

Jangan menggunakan banner dekoratif pada setiap halaman.

---

## 13. Performance Optimization

### Backend

- Ambil data sesuai kebutuhan.
- Hindari N+1 query.
- Hindari query berulang.
- Gunakan agregasi database apabila sesuai.
- Gunakan pagination atau batch processing sesuai kebutuhan.
- Hindari pemrosesan data besar yang tidak diperlukan di PHP.
- Jangan mengubah filter bisnis demi performa.
- Jangan membuat index atau mengubah database secara langsung.

### Frontend

- Hindari pemuatan library ganda.
- Hindari render ulang seluruh halaman untuk perubahan kecil.
- Gunakan event delegation apabila sesuai.
- Hindari DOM manipulation berlebihan.
- Gunakan debounce apabila diperlukan.
- Hindari polling berlebihan.
- Optimalkan aset visual.
- Gunakan lazy loading untuk aset nonkritis apabila sesuai.
- Hindari layout shift.
- Jangan menambahkan dependency yang tidak diperlukan.

Optimasi harus berdasarkan kebutuhan yang teridentifikasi, bukan asumsi.

---

## 14. Execution Workflow

### Step 1 — Identify

Identifikasi:

- Permintaan pengguna.
- Modul terkait.
- Jenis pekerjaan.
- File yang terdampak.
- Panduan wajib.
- Risiko perubahan.

### Step 2 — Inspect

- Baca panduan terkait.
- Cari implementasi yang sudah tersedia.
- Periksa kontrak dan dependensi.
- Periksa perubahan lokal yang sudah ada.
- Hindari eksplorasi yang tidak relevan.

### Step 3 — Implement

- Gunakan pola existing.
- Lakukan perubahan terarah.
- Pertahankan aturan bisnis.
- Gunakan komponen bersama.
- Jangan memperluas ruang lingkup.

### Step 4 — Validate

Lakukan validasi sesuai jenis pekerjaan.

Untuk PHP:

- Periksa syntax.
- Periksa import.
- Periksa route.
- Periksa method dan kontrak respons.

Untuk SQL:

- Periksa alias.
- Periksa binding.
- Periksa JOIN.
- Periksa GROUP BY.
- Periksa filter bisnis.
- Periksa kompatibilitas database.
- Periksa potensi duplikasi.
- Gunakan hanya validasi read-only.

Untuk JavaScript:

- Periksa syntax.
- Periksa event listener.
- Periksa endpoint.
- Periksa state AJAX.
- Periksa keamanan rendering data.

Untuk UI/UX:

- Periksa konsistensi design system.
- Periksa spacing dan alignment.
- Periksa desktop dan mobile.
- Periksa loading, empty, error, dan success state.
- Periksa keyboard navigation.
- Periksa kontras.
- Periksa overflow.
- Periksa console error apabila browser tersedia.

Untuk REST API:

- Periksa kesesuaian payload dengan Playbook.
- Periksa reference dan identifier.
- Periksa format tanggal.
- Periksa batch dan duplicate handling.
- Gunakan mock untuk operasi yang mengubah data.

Jangan mengklaim pengujian berhasil apabila pengujian belum dilakukan.

### Step 5 — Review

Periksa diff akhir.

Pastikan:

- Tidak ada perubahan di luar ruang lingkup.
- Tidak ada kode yang tidak digunakan.
- Tidak ada aset ganda.
- Tidak ada credential yang terekspos.
- Tidak ada perubahan database.
- Tidak ada perubahan aturan bisnis tanpa persetujuan.
- Tidak ada regresi yang diketahui.

---

## 15. Analysis Budget

Sesuaikan kedalaman analisis dengan kompleksitas pekerjaan.

### Level 1 — Simple

Contoh:

- Perubahan label.
- Perubahan ikon.
- Perbaikan syntax.
- Penyesuaian class.
- Perubahan satu kondisi query.

Strategi:

- Baca file target dan panduan terkait.
- Gunakan konteks minimum.
- Lakukan perubahan langsung.
- Validasi bagian yang berubah.

### Level 2 — Standard

Contoh:

- Penambahan filter.
- Perubahan tabel.
- Penambahan modal.
- Perubahan endpoint.
- Redesign satu halaman.

Strategi:

- Baca file target dan dependensi langsung.
- Periksa komponen existing.
- Analisis alur data yang terdampak.
- Lakukan validasi terarah.

### Level 3 — Complex

Contoh:

- Pengembangan modul baru.
- Integrasi resource FHIR baru.
- Perubahan lintas modul.
- Perubahan arsitektur.
- Optimasi performa kompleks.

Strategi:

- Identifikasi dependensi yang relevan.
- Susun rencana implementasi singkat.
- Baca dokumentasi terkait secara bertahap.
- Lakukan validasi lintas bagian yang terdampak.
- Sampaikan risiko dan keputusan teknis penting.

Jangan menggunakan analisis Level 3 untuk pekerjaan Level 1.

Jangan menetapkan batas token yang menyebabkan informasi penting terlewat.

---

## 16. Decision Making

Agen boleh mengambil keputusan teknis kecil secara mandiri apabila:

- Tidak mengubah aturan bisnis.
- Tidak mengubah kontrak.
- Tidak menambah risiko keamanan.
- Mengikuti pola project.
- Mudah dikoreksi.
- Berada dalam ruang lingkup permintaan.

Minta konfirmasi apabila perubahan:

- Mengubah aturan bisnis atau aturan klinis.
- Mengubah struktur database.
- Mengubah autentikasi atau otorisasi.
- Mengubah kontrak API.
- Mengubah arsitektur.
- Menambah dependency utama.
- Mengubah konfigurasi production.
- Memerlukan tindakan yang berpotensi destruktif.

Jika informasi tidak tersedia, lakukan pencarian terarah terlebih dahulu.

Jangan meminta informasi yang dapat diperoleh dari source code atau dokumentasi project.

Jangan mengarang informasi untuk menghindari pertanyaan.

---

## 17. Output & Communication

Gunakan bahasa Indonesia yang jelas, ringkas, dan teknis.

Setelah implementasi, sampaikan hanya informasi yang relevan:

- Ringkasan perubahan.
- File yang diubah.
- Hasil validasi.
- Risiko atau keterbatasan.
- Tindakan lanjutan pengguna apabila diperlukan.

Untuk perubahan sederhana, gunakan respons singkat.

Untuk perubahan kompleks, berikan penjelasan tambahan yang diperlukan.

Jangan:

- Mengulang seluruh permintaan pengguna.
- Menampilkan seluruh source code yang sudah diimplementasikan.
- Menjelaskan teori yang tidak relevan.
- Mengulang dokumentasi project.
- Memberikan rekomendasi di luar ruang lingkup tanpa alasan.
- Mengklaim hasil yang belum diverifikasi.

---

## 18. Definition of Done

Pekerjaan dianggap selesai apabila:

- Permintaan pengguna terpenuhi.
- Implementasi sesuai modul.
- Panduan terkait dipatuhi.
- Aturan bisnis tetap terjaga.
- UI/UX konsisten dengan design system.
- Perubahan responsif dan accessible apabila relevan.
- Validasi yang dapat dilakukan telah dijalankan.
- Tidak ada perubahan database oleh agen.
- Tidak ada perubahan yang tidak diperlukan.
- Keterbatasan dan keputusan penting telah disampaikan.

**Core Principle:**

Understand the task. Read only what matters. Reuse existing components. Implement precisely. Validate proportionally. Deliver exceptional user experience with minimal unnecessary complexity.
