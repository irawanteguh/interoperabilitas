# Script halaman HMVC

Simpan skrip halaman di `public/assets/js/<package>/<halaman>.js` berdasarkan dua segmen rute. Contoh `developer/modules` memakai [modules.js](../../../public/assets/js/developer/modules.js). Letakkan perilaku lintas halaman di `public/assets/js/root/`. Template memuat aset satu kali.

## Alur interaksi

- Tulis fungsi JavaScript bernama sesuai operasi; baca nilai kontrol terlebih dahulu, kemudian gunakan `$.ajax({ url, type, dataType, data, beforeSend, success, error, complete })`.
- Panggil fungsi saat halaman siap dan pada event filter yang relevan. Jangan menggandakan listener atau request. Inisialisasi dalam jQuery ready dan batasi lingkup halaman.
- Ikuti aturan beforeSend: SweetAlert loading, kosongkan target hasil, nonaktifkan pemicu bila diperlukan. Tangani respons kosong, error, pembatalan request, dan pemulihan state.
- Dalam success, validasi responCode dan bentuk responResult. Untuk hasil HTML yang sudah di-escape server, tempatkan hasil dengan pola `const tableresult = response.responResult; $("#resultdatamodules").html(tableresult);`.
- Jika kontrak mengirim array data, render secara aman menggunakan textContent/.text() atau escaping terverifikasi. Jangan menyisipkan teks dari respons langsung ke template literal HTML tanpa escaping.
- Inisialisasi DataTables setelah render selesai bila fitur menggunakan tabel. Gunakan DocumentFragment/requestAnimationFrame hanya bila banyak baris memerlukannya. Jangan menambahkan progres atau rekap yang tidak diminta.
- URL endpoint berasal dari site_url() di view melalui atribut data. Jangan hardcode index.php. Gunakan metode HTTP sesuai rute, bukan menyalin POST untuk semua operasi.
- Format kode menggunakan indentasi empat spasi, kondisi if/elseif satu baris, dan pernyataan pada baris tersendiri. Gunakan bahasa Indonesia untuk pesan pengguna serta CSS komponen dan palet yang sudah disepakati.

Ikuti [siklus AJAX](ajax.md) dan [standar beforeSend](ajax.md#standar-beforesend). Untuk kode `01`, validasi array kosong lalu gunakan tampilan kosong dari [view](views.md).

[Panduan HMVC](hmvc.md)
