# Kelompok tombol status

[Indeks desain](README.md)

Gunakan app-filter-options dengan role=group dan label aksesibel. Pilihan yang disepakati: Semua, Aktif, Nonaktif. Satu pilihan aktif memakai aria-pressed=true; tombol bertipe button agar tidak mengirim formulir.

Tinggi luar 34 px termasuk border dan padding 2 px; tombol di dalam setinggi 28 px. Lebar fit-content dan flex 0 0 auto agar tidak ada ruang kosong kanan. Pilihan aktif teal dengan teks putih, pilihan normal transparan, hover teal gelap. Reset filter mengembalikan pilihan ke Semua.

CSS: [button.css](../../public/assets/css/root/components/button.css). JavaScript: [status-filter.js](../../public/assets/js/root/status-filter.js). Warna mengikuti [palet bersama](palette.md).
