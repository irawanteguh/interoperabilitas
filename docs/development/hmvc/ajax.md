# Pola JavaScript AJAX halaman

Gunakan pola fungsi bernama dan jQuery AJAX seperti contoh pengguna. Simpan skrip di `public/assets/js/<package>/<halaman>.js`; pustaka jQuery dan SweetAlert mengikuti template yang tersedia.

## Susunan fungsi

1. Deklarasikan fungsi bernama sesuai operasi, misalnya `getDataModules()`.
2. Baca nilai input/select ke variabel lokal sebelum request.
3. Panggil `$.ajax()` dengan `url`, `type`, `dataType: 'json'`, `data`, serta callback `beforeSend`, `success`, `error`, dan `complete`.
4. `beforeSend` menyiapkan status loading dan menonaktifkan pemicu bila diperlukan. Gunakan pola SweetAlert pada bagian Standar beforeSend untuk pemuatan data; debounce pencarian agar request tidak dikirim pada setiap penekanan tombol.
5. `success` memvalidasi kontrak respons sebelum merender hasil. Tangani daftar kosong secara terpisah dari kegagalan. Jika endpoint menggunakan `responCode`/`responResult`, periksa kontrak tersebut; jangan memaksakan nama field ini pada endpoint yang sudah memiliki kontrak berbeda.
6. `error` menampilkan pesan kegagalan yang jelas. Abaikan pembatalan request lama; bedakan sesi berakhir dari kegagalan server.
7. `complete` memulihkan kontrol dan status request. Bila render bertahap masih berlangsung setelah request selesai, tutup loading dan pulihkan kontrol setelah render selesai, bukan sebelum waktunya.

## URL, keamanan, dan request berulang

- Ambil URL endpoint dari atribut data yang disiapkan view dengan `site_url()`. Jangan menulis `index.php` atau base URL secara manual.
- Gunakan GET untuk pengambilan data. Gunakan POST sesuai rute dan operasi yang memang memerlukannya, dengan token CSRF bila proteksi diaktifkan. Endpoint tetap memeriksa autentikasi dan otorisasi di server.
- Pisahkan `index()` halaman dari `getData()` endpoint sesuai aturan HMVC. Jangan menulis query di JavaScript atau view.
- Untuk pencarian saat mengetik, gunakan debounce dan batalkan jqXHR sebelumnya; cegah respons lama menimpa hasil terbaru, termasuk render bertahap yang sudah dijadwalkan.
- Masukkan nilai dinamis ke DOM melalui textContent atau jQuery `.text()`. HTML partial dari server harus dihasilkan oleh view yang meng-escape nilai dinamis; jangan menyisipkan data respons mentah ke template HTML.

## Rendering banyak baris dan progres

- Untuk data lokal yang besar, gunakan DocumentFragment dan render bertahap dengan requestAnimationFrame. Ukuran batch awal dapat 200 baris, sesuaikan berdasarkan kebutuhan; jangan mengirim dataset besar bila pagination server lebih sesuai.
- Persentase dihitung dari jumlah item yang sudah dirender dibagi total. Progres ini menunjukkan pemrosesan di browser, bukan persentase unduhan atau pekerjaan server yang tidak terukur.
- Agregasi besar dan aturan bisnis tetap dikerjakan di model/SQL atau lapisan server terkait. Rekap presentasi kecil di browser hanya bila sesuai kebutuhan dan sumber nilai sudah jelas.
- Setelah semua baris selesai dirender, inisialisasi tabel satu kali melalui helper yang tersedia. Jika memperbarui instance DataTables, gunakan API atau destroy dengan benar; jangan menggandakan inisialisasi dan handler.
- Ikuti aturan kolom pertama ps-3 dan terakhir pe-3. Gunakan CSS bersama untuk ukuran, warna, dan layout; jangan menyalin inline style dari contoh.
- Loading SweetAlert, pesan kosong, keberhasilan, dan kegagalan memakai bahasa Indonesia serta warna template. Jangan menambahkan penundaan buatan untuk menampilkan keberhasilan.
- Simpan data sementara dalam lingkup halaman/fungsi; hindari variabel global kecuali diperlukan oleh kontrak fitur yang sudah ada.

Konsep ini mengadopsi susunan fungsi, lifecycle AJAX, rendering batch, dan progres dari contoh pengguna. Aturan keamanan, HMVC, akses database baca-saja, dan palet proyek tetap berlaku.

## Standar beforeSend

Ikuti pola referensi `public/assets/js/developer/masterjenisindikator.js` dan `organization.js` pada proyek Infinite: buka SweetAlert loading, larang penutupan dari luar/Escape, sembunyikan konfirmasi, panggil Swal.showLoading saat dialog terbuka, kemudian kosongkan wadah hasil. Identitas, bahasa, dan warna mengikuti Interoperabilitas SATUSEHAT.

```js
beforeSend: function () {
    Swal.fire({
        title: "Memproses data",
        text: "Mohon tunggu, sistem sedang menampilkan data yang diminta.",
        allowOutsideClick: false,
        allowEscapeKey: false,
        showConfirmButton: false,
        didOpen: () => Swal.showLoading()
    });
    $("#resultdatamodules").attr("aria-busy", "true").empty();
},
```

Ganti ID hasil sesuai view terkait. Untuk request pemuatan data gunakan pola ini; jangan hanya memasang aria-busy tanpa indikator loading yang terlihat. Selaraskan teks dan warna loading dengan template. Jangan menambahkan persentase progres jika kemajuan sebenarnya belum dapat dihitung.

Tutup loading di success sebelum menampilkan hasil atau notifikasi. Di error, ganti loading dengan pesan kegagalan; pembatalan request lama tidak menampilkan error. Complete memulihkan kontrol dan menghapus aria-busy. Jangan memanggil Swal.close secara membabi buta di complete karena dapat menutup notifikasi error atau loading request terbaru. Gunakan identitas request untuk mencegah callback lama mengubah status request aktif. Untuk render bertahap, pertahankan loading hingga render benar-benar selesai.

## Respons sederhana endpoint data HMVC

Ikuti contoh pada AGENTS.md bagian Format sederhana endpoint data HMVC: baca parameter, panggil model, lalu kembalikan responCode/responHead/responDesc/responResult. Kode 00 berarti data ditemukan dan 01 berarti hasil kosong, bukan error server. Gunakan API request dan setJSON milik CodeIgniter 4. Kontrak endpoint yang sudah ada diubah bersama pemanggil JavaScript saat tugas memerlukan penyesuaian; aturan ini tidak mengubah kontrak SATUSEHAT.
