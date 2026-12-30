# Perbandingan master terminologi laboratorium SATUSEHAT

Tanggal pengambilan: 30 Desember 2026. Pembanding: SR01_SATUSEHAT_LOINC, lokasi 001. Database hanya dibaca dengan SELECT, tanpa perubahan data.

## Hasil

- Lima file XLSX sumber resmi disimpan tanpa modifikasi, disertai SHA-256 di sources.json.
- Lampiran memuat 6.594 baris kode pada seluruh sheet yang memiliki kolom kode, termasuk kode LOINC, kode nasional, dan clinical-term. Answer list tidak digabungkan ke kode pemeriksaan.
- Jumlah kode unik seluruh lampiran: 3.304 (pengelompokan berdasarkan kode saja).
- Khusus system http://loinc.org: 2.466 kode unik; 2.112 sudah tersedia di aplikasi, 354 belum ada.
- Seluruh sistem digabung: 2.307 kode ditemukan, 997 belum ada; 2 kode memiliki perbedaan display; tidak ada kode cocok yang seluruh baris lokalnya nonaktif.
- Master aplikasi: 3.007 baris, 2.426 kode unik lokasi 001. Satu kode boleh memiliki beberapa RS_ID; bukan otomatis duplikasi salah.
- 119 kode aplikasi tidak ditemukan di lima lampiran. Ini tidak membuktikan kode tidak valid; lampiran bukan seluruh katalog LOINC global. Jangan menghapusnya berdasarkan laporan ini.
- Perbedaan display: X099219 dan X099220; karakter mikro pada sumber adalah μ, sedangkan teks lokal terbaca sebagai Î¼. Ini indikasi masalah encoding, perlu ditinjau sebelum pembaruan.

## Berkas

- loinc-belum-ada.csv: 354 kode LOINC yang belum ada; kandidat peninjauan penambahan, bukan skrip impor.
- loinc-sudah-ada.csv: 2.112 kode LOINC yang ditemukan beserta RS_ID dan nama lokal.
- master-satusehat.csv / official.json: seluruh kode dari sheet lampiran, beserta sumber, sheet, baris, display, dan code system.
- belum-ada.csv / cocok.csv: perbandingan seluruh sistem kode, termasuk kode nasional.
- beda-nama.csv: perbedaan display setelah normalisasi kapitalisasi dan whitespace.
- lokal-di-luar-lampiran.csv: kode lokal yang tidak ada pada lampiran.
- application-master.json: snapshot kolom terminologi aplikasi saja; tidak berisi data pasien atau credential.
- compare.php: skrip pembacaan XLSX dan SELECT pembanding. Jalankan dari root proyek. Memerlukan PHP OCI8, ZipArchive, SimpleXML, dan mbstring yang tersedia; menggunakan konfigurasi proyek tanpa menampilkan credential.

## Pemeriksaan kolesterol

2093-3 (total), 2085-9 (HDL), dan 2089-1 (LDL) ditemukan pada lampiran resmi dan master aplikasi; masing-masing memiliki dua baris lokal aktif. Kode 18262-6 (LDL direct) dan 13457-7 (LDL calculation) tidak ditemukan pada lima lampiran maupun snapshot master aplikasi. Ketidakadaan dalam lampiran bukan penetapan bahwa kode global tersebut tidak valid.

## Metode dan keterbatasan

Pencocokan menggunakan kode setelah trim. Nama dibandingkan setelah trim, normalisasi whitespace dan kapitalisasi; tidak menggunakan fuzzy matching atau menetapkan mapping klinis baru. Code system sumber dipertahankan, tetapi pencocokan ke database hanya berdasarkan LOINC_ID karena pembanding yang diekspor tidak membawa code system. Baris sumber berulang tetap disimpan untuk mempertahankan provenance; angka kode unik dihitung terpisah. Kode sama belum membuktikan kesesuaian spesimen, metode, satuan, atau kelayakan order/hasil pada layanan lokal.

Sebagian lampiran memiliki code system kosong atau tidak lengkap; nilainya dipertahankan tanpa ditebak. Kode nasional dan clinical-term jangan dimasukkan sebagai http://loinc.org. Tidak ada data yang otomatis ditambahkan, dinonaktifkan, atau diubah.

## Sumber resmi

https://satusehat.kemkes.go.id/platform/docs/id/terminology/loinc/laboratory/
https://s.kemkes.go.id/LampiranLOINC-Lab

Dokumen ditautkan oleh halaman resmi SATUSEHAT:
- Patologi Klinik 1: https://docs.google.com/spreadsheets/d/1blz7jNG1deaEpKfVoqaAIU9DmuoE2P1I/edit
- Patologi Klinik 2: https://docs.google.com/spreadsheets/d/1hF8rbaF_DB806b6fmXEzIB61gMonemHh/edit
- Patologi Anatomi: https://docs.google.com/spreadsheets/d/1IIxBl0lwJfAXoQI822uv5sR80Rl_-ALD/edit
- Mikrobiologi: https://docs.google.com/spreadsheets/d/1YaZSI6urkVSODq9BxTipzmQUHUaRSFfW/edit
- Parasitologi: https://docs.google.com/spreadsheets/d/19Z1dsQZ-1a84ARHWJFy3fnd5bgxGN9Sh/edit

File sumber mempertahankan pemberitahuan hak cipta dan lisensi LOINC. Penggunaan dan distribusi isi LOINC mengikuti https://loinc.org/license.

## Skrip penambahan 354 kode

`insert-354-loinc.sql` disiapkan untuk Oracle berdasarkan metadata tabel dan trigger yang dibaca tanggal 30 Desember 2026. Skrip belum dijalankan ke database. `insert-354-source-data.json` memuat tepat 354 baris sumber yang dipakai, termasuk komponen, spesimen, metode, satuan, dan versi yang tersedia. Jika satu kode muncul beberapa kali pada lampiran, skrip mengambil baris pertama dari urutan nama berkas/sheet/baris; tidak menggabungkan metadata dari baris berbeda. Mapping layanan tidak diubah.

Buka file SQL dengan encoding UTF-8 pada client Oracle. Gunakan koneksi/transaksi khusus dengan autocommit dimatikan; jangan jalankan bersamaan dengan runner atau proses lain yang menulis master LOINC. Jalankan sebagai script (misalnya F5 di SQL Developer/Toad) dengan DBMS Output aktif. `SET DEFINE OFF` mencegah teks berisi ampersand dianggap variabel substitusi.

Skrip mengambil EXCLUSIVE LOCK NOWAIT karena trigger yang tersedia membentuk RS_ID dari COUNT(RS_ID)+1. Setiap INSERT dilakukan satu per satu agar trigger membaca jumlah baris terbaru. Benturan ID akan membatalkan blok ke savepoint; trigger atau sequence tidak diubah. Jika tabel sedang digunakan penulis lain, lock dapat gagal; gunakan waktu pemeliharaan yang sesuai. Lock dilepas setelah transaksi diselesaikan.

Kode yang sudah ada pada lokasi 001 dilewati, termasuk baris nonaktif; tidak ada UPDATE. Output menunjukkan jumlah ditambahkan/dilewati. Tidak ada COMMIT otomatis: tinjau hasil lalu jalankan COMMIT atau ROLLBACK sendiri pada sesi yang sama. SQL error mengembalikan perubahan blok ini ke savepoint dan melempar ulang error. Pengujian yang dilakukan agen hanya validasi generator, jumlah kode unik, kesesuaian sumber, serta panjang byte terhadap kolom; bukan eksekusi INSERT atau validasi runtime PL/SQL.
