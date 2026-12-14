# Card filter

Gunakan `.app-filter-card` untuk filter khusus; jangan mengubah card biasa. Contoh tersedia di Developer → Component.

Header `.app-filter-heading` berisi ikon, judul, dan deskripsi. Form `.app-filter-fields` memakai label di atas kontrol. Kontrol berjajar selebar 220 px dengan gap 16 px; tombol Terapkan dan Atur ulang mengikuti di kanan, sejajar bagian bawah. Pada ponsel, kontrol menjadi satu kolom.

Gunakan latar lembut, border luar tipis, aksen atas teal 3 px, dan radius 14 px. Header dan form tidak dipisahkan garis. Footer `.app-filter-scope` menampilkan keterangan cakupan atau status dengan latar teal lembut dan garis atas tipis sesuai referensi.

Padding horizontal 20 px di desktop dan 16 px di ponsel. Select dan input setinggi 34 px, padding 6px 10px, ukuran teks .85rem; tombol minimum 34 px. Hover dan fokus kontrol memakai warna utama template. Warna mengikuti variabel palet bersama, termasuk hover dan fokus. Validasi urutan tanggal, sediakan reset dan pesan role=status. Contoh tidak mengakses database.

CSS: [filter-card.css](../../public/assets/css/root/components/filter-card.css). JavaScript: [filter-card.js](../../public/assets/js/root/filter-card.js).

Select layanan menggunakan Select2 berukuran 34 px. Dropdown diberi kelas app-filter-select-dropdown agar hover teal lembut dan pilihan aktif teal berlaku saat dropdown berada di body. Reset wajib memperbarui tampilan Select2 melalui event change.

Kalender Flatpickr memakai kelas app-filter-calendar: tanggal terpilih teal, hover teal lembut, hari ini berbatas teal, dan fokus mengikuti palet. Tema dibatasi pada kalender card filter, termasuk kontrol waktu bila digunakan.

CSS dipisahkan berdasarkan tanggung jawab: [Select2](../../public/assets/css/root/components/select2.css), [input dan kalender](../../public/assets/css/root/components/datetime-picker.css), serta [tombol](../../public/assets/css/root/components/button.css). filter-card.css hanya mengatur struktur dan jarak kartu. Template memuat semua file secara otomatis.

Variasi filter status memakai app-filter-options berisi tombol Semua, Aktif, dan Nonaktif dalam role=group. Pilihan awal Semua. Satu tombol aktif ditandai aria-pressed=true dengan latar teal dan teks putih. Pilihan lain berlatar transparan di atas teal lembut. Hover teal gelap, tinggi tombol 34 px. CSS tombol di button.css dan interaksi di public/assets/js/root/status-filter.js; pesan role=status menjelaskan pilihan contoh tanpa akses database.

Pilihan status berada dalam card filter yang sama dengan layanan dan tanggal, sebelum tombol Terapkan/Atur ulang. Terapkan mencantumkan semua pilihan pada status; reset mengembalikan pilihan status ke Semua.

Tinggi total kelompok pilihan status disamakan dengan input dan Select2: 34 px termasuk border dan padding. Gunakan padding pembungkus 2 px dan tinggi tombol di dalamnya 28 px.

Lebar kelompok status mengikuti isi dengan width: fit-content dan flex: 0 0 auto. Selector khusus kelompok harus mengalahkan aturan lebar kontrol filter agar tidak tersisa ruang kosong di kanan.

## Standar judul dan deskripsi

| Elemen | Ukuran | Ketebalan | Warna | Jarak |
| --- | --- | --- | --- | --- |
| Judul filter | 1.1rem | 600 | var(--app-text) | Margin 0 |
| Deskripsi | .85rem | 400 | #48656d | Margin atas 6 px; lainnya 0 |

Ikon judul berukuran .85rem dan memakai var(--app-primary). Semua elemen mewarisi font template. Jangan mengubah ketebalan deskripsi menjadi semibold atau bold.
