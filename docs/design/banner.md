# Banner

Gunakan banner untuk pengantar halaman atau modul, berisi judul dan deskripsi singkat. Jangan menambahkan tombol atau variasi dekorasi lain tanpa permintaan.

- Pembungkus `app-banner`, judul `app-banner-title`, deskripsi `app-banner-description`.
- Hubungkan `aria-labelledby` ke ID judul yang unik. Pilih tingkatan heading sesuai hierarki halaman.
- Latar memakai `var(--app-primary)` dan teks putih. Font mewarisi template.
- Padding 24 px, radius 12 px. Judul 1.5rem dengan ketebalan 600 dan line-height 1.4; deskripsi .9rem dengan ketebalan 400 dan line-height 1.7, margin atas 8 px.
- Pada layar hingga 575 px, padding 16 px dan judul 1.25rem. Tinggi mengikuti isi; teks panjang membungkus tanpa terpotong.
- Jarak banner ke komponen berikutnya 16 px.

CSS: [banner.css](../../public/assets/css/root/components/banner.css). Palet: [palette.md](palette.md). Contoh di Developer → Component. Banner ini tidak memerlukan JavaScript.

Banner menggunakan aset lokal public/assets/media/banners/faq-betawi-scatter.png, disalin dari referensi yang ditentukan pengguna. Gunakan background-size cover dan overlay gelap ringan untuk menjaga keterbacaan teks putih.
