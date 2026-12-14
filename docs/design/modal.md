# Modal

- Simpan markup modal modul di app/Modules/<Modul>/Modal/<Controller>.php dan sertakan sekali melalui layout dashboard-light-aside.php sebelum script.php. Batasi include pada rute halaman terkait agar ID modal tidak berulang.
- Layout otomatis membaca segmen pertama sebagai package dan segmen kedua sebagai halaman, lalu memakai ucfirst untuk nama folder dan file. Contoh developer/modules memuat app/Modules/Developer/Modal/Modules.php. Nama segmen hanya boleh berisi huruf, angka, underscore, atau tanda hubung. File hanya disertakan jika tersedia. Sesuaikan nama folder dan file dengan pola ini tanpa menambah kondisi per modul.
- Folder Modal berada di luar folder Views. Sertakan melalui path tetap, misalnya `require APPPATH . 'Modules/Developer/Modal/Modules.php';`. Pemanggilan `view()` memakai pencarian folder Views sehingga tidak digunakan untuk partial pada lokasi ini. Jangan membentuk path include dari request.
- Gunakan Bootstrap Modal dan Dropdown bawaan template. Buka melalui event delegasi untuk item hasil AJAX.
- Gunakan ID unik, aria-labelledby, judul, label input, dan tombol tutup. Bootstrap menangani fokus dan Escape.
- Isi nilai melalui .val() atau textContent. Gunakan palet dan Poppins bersama serta CSS [modal.css](../../public/assets/css/root/components/modal.css).
- Pisahkan tampilan edit dari proses penyimpanan. Jangan menampilkan keberhasilan simpan sebelum endpoint berhasil. Verifikasi alur tulis dengan mock sesuai aturan database.
