# Aturan pengembangan Interoperabilitas SATUSEHAT

## Ruang lingkup antarmuka

- Buat atau ubah hanya komponen dan CSS yang diminta pengguna secara eksplisit. Jangan menambahkan komponen, variasi, atau interaksi lain tanpa permintaan.
- Gunakan [Developer → Component](http://localhost/interoperabilitas/developer/component) sebagai contoh komponen yang telah disepakati.
- Sebelum mengubah komponen, baca [indeks desain](docs/design/README.md) dan panduan komponen terkait. Aturan spesifik disimpan di `docs/design/`; AGENTS.md memuat aturan umum dan tautan referensi.

## Lokasi aset dan palet warna

- Perubahan gaya UI/UX dilakukan di `public/assets/css/root/`, sedangkan interaksi JavaScript di `public/assets/js/root/`. Perubahan di luar lokasi tersebut hanya mengikuti permintaan eksplisit pengguna.
- Tempatkan tema umum dan palet warna di `public/assets/css/root/general/`. Gunakan [template-colors.css](public/assets/css/root/general/template-colors.css) sebagai sumber warna bersama.
- Tempatkan CSS khusus komponen di `public/assets/css/root/components/`. Jangan membuat CSS komponen yang belum diminta.
- Template memuat CSS general sebelum components secara otomatis. Jangan memuat ulang aset yang sama melalui view atau stylesheet halaman.
- Gunakan variabel palet bersama untuk warna normal, hover, fokus, dan aktif. Jangan menggandakan definisi palet di CSS komponen.

## Komponen card

- Ikuti [panduan card](docs/design/card.md) dan gunakan [card.css](public/assets/css/root/components/card.css).
- Gunakan struktur header berisi judul serta deskripsi dan body berisi konten. Header dan body tanpa garis pemisah; judul mengikuti warna utama template.
- Header card menyediakan pencarian di kanan untuk isi yang dapat dicari, sesuai [panduan card](docs/design/card.md). Jangan menambahkan tombol, footer, atau variasi lain kecuali diminta pengguna.

- Untuk card filter yang diminta pengguna, ikuti [panduan card filter](docs/design/filter-card.md) dan [filter-card.css](public/assets/css/root/components/filter-card.css). Gaya card filter terpisah dari card biasa.

## Komponen kartu tabel

- Sebelum membuat atau mengubah kartu tabel, ikuti [panduan kartu tabel](docs/design/table-card.md), [table-card.css](public/assets/css/root/components/table-card.css), dan [table-card.js](public/assets/js/root/table-card.js).
- Gunakan pola judul dan deskripsi di kiri header serta pencarian berlabel di kanan, dengan tabel di body. Ikuti contoh yang disepakati di Developer → Component.
- Kolom pertama pada thead dan tbody wajib memakai ps-3; kolom terakhir memakai pe-3. Kolom aksi terakhir tetap text-end. Pertahankan kelas saat DataTables menggambar ulang.
- Gunakan satu inisialisasi tabel dan handler pencarian, pesan data kosong yang jelas, serta footer jumlah baris, informasi hasil, dan pagination sesuai panduan.

## Margin dan padding

- Ikuti ukuran margin, padding, dan gap pada panduan serta CSS komponen. Jangan menetapkan ukuran baru tanpa kebutuhan dari permintaan pengguna.
- Gunakan padding untuk jarak isi terhadap batas komponen, margin untuk jarak antarkomponen, dan gap untuk jarak antaritem flex atau grid. Hindari jarak ganda yang berlebihan.
- Samakan padding horizontal header dan body agar judul, deskripsi, serta konten sejajar. Hilangkan margin bawah elemen terakhir body bila tidak diperlukan.
- Simpan ukuran dan penyesuaian responsif pada CSS komponen bersama. Jangan menggunakan inline style atau utility margin/padding yang menimpa standar komponen. Utility ps-3 dan pe-3 pada kolom tepi tabel merupakan bagian dari standar kartu tabel.
- Gunakan jarak konsisten untuk komponen sejenis. Jangan memakai margin negatif atau padding tambahan untuk menutupi masalah perataan; perbaiki aturan layout terkait.
- Periksa jarak pada desktop dan ponsel. Ikuti breakpoint panduan komponen agar konten tidak terpotong atau menimbulkan gulir horizontal halaman.
- Tampilan tabel tanpa data wajib mengikuti [aturan kondisi kosong](docs/design/table-card.md#tampilan-wajib-saat-data-kosong): ikon dokumen teal, judul "Belum ada data tersedia", dan petunjuk mengubah periode atau filter, semuanya rata tengah.

## Tipografi judul dan deskripsi

- Ukuran, ketebalan, warna, dan jarak judul/deskripsi wajib mengikuti panduan variasi yang digunakan: [card biasa](docs/design/card.md#standar-judul-dan-deskripsi), [card filter](docs/design/filter-card.md#standar-judul-dan-deskripsi), atau [kartu tabel](docs/design/table-card.md#standar-judul-dan-deskripsi).
- Gunakan ketebalan 600 untuk judul dan 400 untuk deskripsi. Warisi font template; jangan menetapkan font baru atau mengandalkan ukuran heading bawaan.
- Definisikan tampilan di CSS bersama komponen, tanpa override inline atau utility tipografi yang bertentangan.
- Judul dan deskripsi card biasa serta kartu tabel wajib seragam: judul 1.1rem, ketebalan 600, warna var(--app-primary); deskripsi .85rem, ketebalan 400, warna #48656d, dengan margin atas 6 px.
