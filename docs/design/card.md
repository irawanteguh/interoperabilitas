# Card

Gunakan card sederhana untuk mengelompokkan judul, deskripsi, dan isi. Referensi tampilan: [Developer → Component](http://localhost/interoperabilitas/developer/component).

## Struktur

- Pembungkus: `card app-card`, dengan `aria-labelledby` yang menunjuk ID judul unik.
- Header: `card-header app-card-header`, berisi judul `app-card-title` dan deskripsi `app-card-description`.
- Body: `card-body app-card-body`, berisi konten yang diminta pengguna.
- Header dan body tidak menggunakan border atau garis pemisah. Letakkan pencarian di kanan header bila isi card dapat dicari. Jangan menambahkan tombol atau footer kecuali diminta.

## Tampilan

Gunakan [card.css](../../public/assets/css/root/components/card.css), tanpa membuat duplikasi CSS halaman. Card berlatar putih, tanpa border, dengan radius 12 px. Seluruh teks mewarisi font template.

Judul memakai warna utama template `var(--app-primary)`, ukuran 1.1rem dan ketebalan 600. Deskripsi berukuran .85rem, warna #48656d, dengan jarak atas 6 px. Teks body berukuran .85rem dan mengikuti warna teks tema. Variabel palet berasal dari [template-colors.css](../../public/assets/css/root/general/template-colors.css).

Padding header adalah 20px 20px 12px dan body 12px 20px 20px. Pada layar hingga 575 px, padding header menjadi 16px 16px 10px dan body 10px 16px 16px. Hilangkan margin bawah elemen terakhir body.

## Contoh

```html
<section class="card app-card" aria-labelledby="example-card-title">
    <div class="card-header app-card-header">
        <h2 id="example-card-title" class="app-card-title">Contoh card</h2>
        <p class="app-card-description">Deskripsi singkat mengenai isi kartu.</p>
    </div>
    <div class="card-body app-card-body">
        <p>Area ini digunakan untuk menampilkan konten kartu.</p>
    </div>
</section>
```

Sesuaikan tingkatan heading dengan hierarki halaman dan escape nilai dinamis sesuai konteks HTML. Pastikan konten tetap terbaca di ponsel.

## Variasi yang telah disepakati

- [Card filter](filter-card.md): kontrol filter dengan aksen teal dan keterangan cakupan.
- [Kartu tabel](table-card.md): judul/deskripsi, pencarian, tabel, pesan kosong, dan footer DataTables. Kolom pertama memakai ps-3 dan terakhir pe-3 pada thead serta tbody.

Gunakan CSS variasi masing-masing tanpa mengubah gaya card dasar.

## Standar judul dan deskripsi

| Elemen | Ukuran | Ketebalan | Warna | Jarak |
| --- | --- | --- | --- | --- |
| Judul card | 1.1rem | 600 | var(--app-primary) | Margin 0 |
| Deskripsi | .85rem | 400 | #48656d | Margin atas 6 px; lainnya 0 |

Gunakan heading sesuai hierarki halaman, bukan ukuran heading bawaan untuk menentukan tampilan. Warisi font template. Spesifikasi ini berlaku untuk card biasa; variasi filter dan tabel mengikuti panduannya masing-masing.

## Pencarian pada header

Kelompokkan judul dan deskripsi di kiri header, serta input pencarian di kanan. Berlaku untuk card biasa dan kartu tabel yang berisi data yang dapat dicari. Card tanpa isi yang dapat dicari tidak memerlukan pencarian.

Gunakan input type=search berukuran kecil, label aksesibel, dan ID unik. Hubungkan aria-controls ke area yang disaring. Pada ponsel, pencarian turun di bawah kelompok judul dan memenuhi lebar header. Padding horizontal header dan body tetap sejajar.

Pencarian hanya menyaring isi card terkait. Tampilkan pesan hasil kosong yang jelas dan gunakan warna fokus sesuai palet template. Jangan menambahkan kolom pencarian tanpa fungsi penyaringan.

Contoh card dengan pencarian memakai pembungkus app-data-card, header app-data-card-header, pencarian app-data-card-search, dan body app-data-card-body dari table-card.css agar bingkai, padding, tipografi, serta pencarian sama dengan kartu Daftar E-Klaim. Body dapat berisi daftar atau tabel.
