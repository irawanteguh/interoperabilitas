# Select2

[Indeks desain](README.md)

Gunakan Select2 bawaan template untuk pilihan layanan. Tinggi 34 px, teks .85rem, padding 6px 30px 6px 10px untuk menyisakan ruang panah. Lebar mengikuti pembungkus. Label wajib terhubung ke select melalui ID unik. Inisialisasi hanya sekali; reset memperbarui tampilan melalui event change.

Dropdown memakai app-filter-select-dropdown karena ditempel ke body. Hover teal lembut, pilihan aktif teal dengan teks putih, dan pilihan aktif saat hover teal gelap.

CSS: [select2.css](../../public/assets/css/root/components/select2.css). JavaScript: [filter-card.js](../../public/assets/js/root/filter-card.js). Warna mengikuti [palet bersama](palette.md).

Select dalam modal wajib menggunakan Select2 dengan dropdownParent ke modal agar fokus dan pencarian berfungsi. Terapkan class dropdown bertema yang sama dan tinggi 34 px. Modules Header menampilkan nama serta ID induk kategori C atau submenu Y. Kecualikan modul sendiri dan keturunannya untuk mencegah siklus.
