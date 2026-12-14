# Views HMVC

Gunakan `app/Modules/<Modul>/Views/v_<Controller>.php`. Contoh [v_Modules.php](../../../app/Modules/Developer/Views/v_Modules.php).

- View modul hanya menampilkan konten halaman berdasarkan data dari controller. Jangan mengakses database, membaca request untuk logika bisnis, atau melakukan perubahan data di view.
- Deklarasikan data yang diterima dengan PHPDoc `@var`. Inisialisasi nilai cadangan untuk variabel opsional sebelum digunakan agar tidak ada variabel tidak terdefinisi.
- Escape teks dan atribut dinamis menggunakan `esc()` dengan konteks yang sesuai. Render HTML view modul melalui `$contents` pada layout, dengan nilai dinamis di dalamnya sudah di-escape.
- Ikuti panduan komponen di `docs/design/`. Tempatkan CSS dan JavaScript sesuai aturan lokasi aset; jangan menambahkan gaya atau skrip inline untuk menggantikan aset bersama.

## Wadah hasil AJAX

- View menampung struktur halaman, kontrol ber-ID unik, dan wadah hasil seperti `id="resultdatamodules"`. View tidak menjalankan query.
- Gunakan satu view utama. Sediakan `<template>` untuk daftar, item, dan kondisi kosong serta wadah hasil ber-ID unik. Pada Modules gunakan `#resultdatamodules`. Jangan gunakan flag `dataOnly` atau render view kembali lewat endpoint daftar. Sediakan hanya tautan GET statis yang terdaftar untuk navigasi katalog.

- Buat URL dengan `site_url()` dan escape dalam konteks atribut pada `data-source`. Hubungkan input pencarian ke wadah hasil melalui `aria-controls`. Gunakan `aria-live="polite"` untuk pembaruan hasil.
- Jika hasil kosong berupa `[]`, sediakan markup kondisi kosong di view. Ikuti [panduan desain](../../design/README.md) dan [aturan script](script.md).

[Panduan HMVC](hmvc.md)
