# Modal

- Simpan markup modal modul di app/Modules/<Modul>/Modal/<Controller>.php dan sertakan sekali melalui layout dashboard-light-aside.php sebelum script.php. Batasi include pada rute halaman terkait agar ID modal tidak berulang.
- Layout otomatis membaca segmen pertama sebagai package dan segmen kedua sebagai halaman, lalu memakai ucfirst untuk nama folder dan file. Contoh developer/modules memuat app/Modules/Developer/Modal/Modules.php. Nama segmen hanya boleh berisi huruf, angka, underscore, atau tanda hubung. File hanya disertakan jika tersedia. Sesuaikan nama folder dan file dengan pola ini tanpa menambah kondisi per modul.
- Folder Modal berada di luar folder Views. Sertakan melalui path tetap, misalnya `require APPPATH . 'Modules/Developer/Modal/Modules.php';`. Pemanggilan `view()` memakai pencarian folder Views sehingga tidak digunakan untuk partial pada lokasi ini. Jangan membentuk path include dari request.
- Gunakan Bootstrap Modal dan Dropdown bawaan template. Buka melalui event delegasi untuk item hasil AJAX.
- Gunakan ID unik, aria-labelledby, judul, label input, dan tombol tutup. Bootstrap menangani fokus dan Escape.
- Isi nilai melalui .val() atau textContent. Gunakan palet dan Poppins bersama serta CSS [modal.css](../../public/assets/css/root/components/modal.css).
- Pisahkan tampilan edit dari proses penyimpanan. Jangan menampilkan keberhasilan simpan sebelum endpoint berhasil. Verifikasi alur tulis dengan mock sesuai aturan database.

## Ukuran dan tata letak UI/UX

- Pilih ukuran sesuai jumlah field dan panjang konten. Formulir sedang memakai modal-md dengan lebar maksimum 560 px melalui CSS bersama. Gunakan ukuran lain hanya bila kontennya membutuhkan.
- Pakai app-modal, modal-dialog-centered, dan modal-dialog-scrollable agar body dapat digulir dengan header serta footer tetap tersedia.
- Header berisi judul 1.1rem bobot 600 warna utama dan deskripsi .85rem bobot 400. Tombol tutup di kanan atas. Header tanpa garis pemisah. Footer memakai border-top 1 px berwarna #d8e9e7 dan padding vertikal 12 px dan horizontal 16 px.
- Padding horizontal header dan body 24 px pada desktop serta 16 px pada ponsel. Footer memakai padding vertikal 12 px dan horizontal 16 px pada semua ukuran layar. Jarak field 16 px, label ke kontrol 6 px.
- Gunakan grid Bootstrap dengan pembungkus `row g-4`. Setiap field wajib memiliki pembungkus kolom. Gunakan `col-12` untuk field penuh dan `col-12 col-sm-6` untuk field berpasangan. Sesuaikan angka kolom dan breakpoint dengan kebutuhan isi. Pada ponsel gunakan satu kolom tanpa gulir horizontal.
- Atur lebar field langsung melalui class `col-*` pada markup modal. Jangan membuat class grid tambahan seperti app-modal-grid atau app-modal-field-full untuk menggantikan grid Bootstrap. Contoh implementasi ada di [Modal/Modules.php](../../app/Modules/Developer/Modal/Modules.php).
- Kontrol berukuran kecil dengan tinggi minimum 34 px. Gunakan label yang terlihat, keterangan singkat bila perlu, atribut required sesuai validasi server, dan tampilan readonly yang jelas.
- Footer rata kanan dengan Batal dan satu aksi utama yang menjelaskan hasilnya, misalnya Simpan perubahan. Cegah submit berulang selama request.
- Saat dibuka, isi data terbaru dan hapus pesan error lama. Pertahankan nilai saat validasi gagal, tampilkan pesan yang dapat ditindaklanjuti, serta arahkan fokus ke field bermasalah bila diketahui.
- Periksa fokus awal, urutan Tab, Escape, pengembalian fokus ke pemicu, keterbacaan, dan posisi tombol pada desktop serta ponsel. Jangan menambahkan penyimpanan atau field di luar kebutuhan fitur.

## Acuan visual formulir modal

Gunakan contoh gambar yang diberikan pengguna sebagai acuan formulir edit. Sesuaikan field dengan kebutuhan fitur dan kolom yang benar-benar tersedia.

- Nama modul dan kelas ikon memakai lebar penuh. Package dan Def Controller berpasangan dalam dua kolom dengan lebar sama. Kode status dan versi dapat berpasangan bila fitur memiliki kedua field tersebut. Jangan menambahkan field hanya untuk meniru gambar.
- Label berada di atas input, rata kiri, dengan ukuran .85rem dan bobot 500. Input berukuran kecil, bersudut lembut, berlatar abu-abu muda template, dan tanpa border mencolok pada keadaan normal. Fokus memakai palet teal dengan indikator yang jelas.
- Teks bantuan berada langsung di bawah field atau pasangan field terkait, berukuran .8rem dengan warna sekunder dan jarak atas 6 px. Contoh kelas ikon dapat ditulis sebagai kode inline seperti `bi bi-grid-3x3-gap`.
- Untuk navigasi modul, jelaskan bahwa Package wajib diisi jika Def Controller diisi. Terapkan ketergantungan tersebut pada validasi ketika fitur menggunakan pasangan field ini.
- Jaga jarak vertikal 16 px antarkelompok dan perataan tepi input. Nama atau nilai panjang tetap terbaca. Pada ponsel, pasangan field turun menjadi satu kolom.
- Footer menempatkan Batal di kiri tombol Simpan perubahan pada sisi kanan. Batal menggunakan warna netral lembut, sedangkan aksi simpan memakai teal dan teks putih. Header tanpa garis. Beri footer border-top 1 px berwarna #d8e9e7 sebagai pemisah dari body, dengan padding vertikal 12 px dan horizontal 16 px.
- Gunakan CSS bersama untuk mewujudkan acuan ini. Ukuran modal mengikuti kebutuhan isi, dengan modal-md sebagai ukuran formulir sedang.

- Input modal memakai class Metronic form-control-solid dan select memakai form-select-solid, bersama ukuran sm. Label, nilai input, placeholder, dan bantuan mengikuti warna bawaan Metronic. Select2 memakai latar solid yang sama dengan hover serta pilihan teal sesuai palet.
