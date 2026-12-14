# Kartu tabel

Gunakan `.app-data-card` untuk daftar data: judul dan deskripsi di kiri header, pencarian berlabel di kanan. Body menampung tabel semantik dengan gulir horizontal lokal. Pada ponsel pencarian memenuhi lebar kartu.

Header tabel berlatar teal lembut dengan sudut luar membulat. Kolom aksi terakhir rata kanan. Kondisi kosong menampilkan ikon dokumen teal, judul, serta petunjuk mengubah filter. Jangan mengisi data pasien nyata untuk contoh.

Footer DataTables menempatkan jumlah baris dan informasi hasil di kiri, pagination di kanan; kontrol membungkus pada ponsel. Gunakan satu inisialisasi DataTables dan satu handler pencarian. Contoh E-Klaim tidak mengakses database.

CSS: [table-card.css](../../public/assets/css/root/components/table-card.css). JavaScript: [table-card.js](../../public/assets/js/root/table-card.js). Warna mengikuti palet general/template-colors.css.

Kolom pertama thead dan tbody memakai ps-3; kolom terakhir memakai pe-3. Kolom aksi terakhir tetap text-end. Terapkan juga saat DataTables menggambar ulang, termasuk sel pesan kosong.

## Tampilan wajib saat data kosong

Jika tabel belum memiliki data, gunakan tampilan sesuai contoh yang disepakati:

- Tampilkan ikon dokumen bergaris berwarna teal di tengah area body tabel, dengan ukuran sekitar 26 px.
- Di bawah ikon, tampilkan judul **Belum ada data tersedia** berukuran .85rem, ketebalan 500, dan warna teks utama template.
- Di bawah judul, tampilkan petunjuk **Ubah periode atau filter untuk melihat data yang tersedia.** berukuran .85rem dengan warna teks sekunder.
- Susun ikon, judul, dan petunjuk secara vertikal, rata tengah, dengan gap 10 px serta padding vertikal yang cukup. Gunakan kelas app-data-empty dari table-card.css; ikon bersifat dekoratif dengan aria-hidden=true dan pesan memakai role=status.
- Tampilkan pesan di satu sel body yang membentang seluruh kolom. Pertahankan header tabel dan footer informasi jumlah baris; jangan membuat baris data palsu.
- Bedakan hasil pencarian kosong dari tabel tanpa data: hasil pencarian memakai judul **Tidak ada data yang sesuai** dan petunjuk **Ubah kata pencarian untuk melihat data yang tersedia.**
- Jangan gunakan tampilan kosong untuk menyembunyikan kegagalan pemuatan atau status loading; gunakan pesan sesuai kondisi sebenarnya.

## Standar judul dan deskripsi

| Elemen | Ukuran | Ketebalan | Warna | Jarak |
| --- | --- | --- | --- | --- |
| Judul kartu tabel | 1.1rem | 600 | var(--app-primary) | Margin 0 |
| Deskripsi | .85rem | 400 | #48656d | Margin atas 6 px; lainnya 0 |

Gunakan heading sesuai hierarki halaman dan font yang diwarisi dari template. Pertahankan judul serta deskripsi sebagai satu kelompok di kiri header; pencarian di kanan.
