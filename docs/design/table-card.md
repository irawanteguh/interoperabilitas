# Kartu tabel dan daftar

Gunakan `card app-table-card` untuk daftar atau tabel yang memerlukan judul, deskripsi, dan pencarian. Header memakai `card-header app-table-heading`. Di dalamnya, kelompokkan judul `app-table-title` dan deskripsi `app-table-description` di kiri. Letakkan form `app-table-search` sebagai elemen sejajar di kanan.

Judul menyebut data yang ditampilkan. Deskripsi singkat menjelaskan cakupan atau tindakan yang tersedia. Beri form label yang dapat diakses dan sediakan tombol reset saat pencarian aktif. Pada layar hingga 575 px, pencarian turun ke baris berikutnya dan memakai lebar kartu.

Sejajarkan header dan isi dengan padding horizontal 24 px di desktop dan 16 px di ponsel. Sisakan 20 px antara header dan isi, serta 5 px antara judul dan deskripsi. Gunakan [CSS bersama](../../public/assets/css/root/table-card.css) dan [palet antarmuka](pallate_color.md).

Developer → Modules menerapkan pola ini pada daftar hierarki. Pencarian menggunakan parameter GET `q` dan mempertahankan induk dari modul yang cocok. Untuk daftar berbentuk tabel, tempatkan scroll horizontal di pembungkus tabel.
