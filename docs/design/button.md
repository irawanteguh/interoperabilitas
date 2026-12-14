# Tombol

[Indeks desain](README.md)

Tombol Terapkan dan Atur ulang menggunakan ukuran kecil minimum 34 px, padding 6px 10px, teks .85rem, dan radius 8 px. Terapkan bertipe submit; Atur ulang bertipe reset.

Terapkan memakai warna utama dengan teks putih dan ketebalan 600. Tombol pendukung memakai latar teal lembut dan teks teal. Hover teal gelap dengan teks putih; fokus keyboard bergaris teal.

CSS: [button.css](../../public/assets/css/root/components/button.css). JavaScript: [filter-card.js](../../public/assets/js/root/filter-card.js). Warna mengikuti [palet bersama](palette.md).

- Tombol dropdown yang terbuka (.show atau aria-expanded=true), fokus, hover, dan aktif wajib memakai warna teal palet bersama dengan teks putih. Setelah ditutup, tombol kembali ke warna normal.

## Dropdown Actions

- Gunakan Bootstrap dropdown-menu dropdown-menu-end app-actions-menu p-2. Menu berlatar putih, border lembut, radius 10 px, dan lebar minimum 190 px.
- Item memakai dropdown-item d-flex align-items-center gap-3 rounded. Ikon di kiri dan label di kanan, teks .85rem, padding 8 px vertikal dan 12 px horizontal.
- Edit menggunakan ikon bi-pencil dan Tambah Submodul menggunakan bi-plus-lg. Teks dan ikon memakai warna utama. Hover, fokus, serta aktif memakai latar teal lembut dan teks teal.
- Hubungkan setiap item ke tindakan yang tersedia. Jika tindakan belum diimplementasikan, nonaktifkan tombol dan jelaskan statusnya. Jangan menyediakan tombol aktif tanpa perilaku.
- Gunakan [button.css](../../public/assets/css/root/components/button.css) bersama. Pertahankan perilaku keyboard Bootstrap.
