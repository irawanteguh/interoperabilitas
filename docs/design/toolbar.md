# Toolbar

- Simpan partial toolbar modul di `app/Modules/<Modul>/Toolbar/<Controller>.php`. Gunakan `role="toolbar"` dengan label yang menjelaskan tindakan.
- Controller memberikan path tetap melalui `toolbarPath` ke layout bersama. Layout memuat partial melalui `app/Views/template/toolbar.php`. Gunakan tombol Bootstrap berukuran `sm` dan ikon Bootstrap Icons.
- Kelompokkan tindakan tambah melalui dropdown Bootstrap dengan `dropdown-menu-end app-actions-menu p-2`, mengikuti [panduan tombol](button.md#dropdown-actions).
- Mapping Location menyediakan Add Location Room dan Add Location Polyclinic. Selama Polyclinic belum diimplementasikan, tombolnya dinonaktifkan dengan keterangan “Segera tersedia”.
- Add Location Room membuka modal yang sama dengan pembaruan Location. Pilih kamar melalui Select2; kode, nama, dan deskripsi terisi otomatis. Nama dan deskripsi memakai `KAMAR RAWAT INAP <RUANGRWT_ID>`.
- Gunakan class bawaan dan aset bersama tanpa CSS atau JavaScript inline tambahan.
