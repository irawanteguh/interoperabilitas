# CSS halaman HMVC

## Class Bootstrap 5 dan Metronic

- Utamakan class Bootstrap 5 dan template Metronic yang tersedia untuk struktur dan tampilan HMVC. Gunakan grid seperti `row`, `col-12`, dan `col-sm-6`, utility flex, gap, margin, padding, serta class komponen bawaan.
- Gunakan `form-label`, `form-control form-control-sm`, `form-select form-select-sm`, `btn btn-sm`, `dropdown-menu`, dan struktur modal bawaan sesuai fungsinya. Pertahankan atribut data-bs dan perilaku JavaScript Bootstrap.
- Pilih ukuran dan jarak dari utility bawaan yang sesuai kebutuhan. Jangan membuat class baru yang hanya menggandakan satu utility yang sudah tersedia.
- Gunakan CSS bersama untuk palet warna dan kebutuhan desain yang belum dipenuhi class bawaan. Batasi override pada lingkup komponen dan hindari perubahan global yang merusak perilaku template.
- Saat memperbaiki layout, periksa class Bootstrap dan Metronic yang sudah digunakan sebelum menambah selector CSS. Ikuti standar komponen yang disepakati serta periksa tampilan responsif.

- Sebelum mengubah tampilan, baca [indeks desain](../../design/README.md) dan panduan komponen terkait. Buat hanya CSS yang diminta.
- Simpan tema dan palet di `public/assets/css/root/general/`. Gunakan variabel [template-colors.css](../../../public/assets/css/root/general/template-colors.css) untuk keadaan normal, hover, fokus, aktif, dan terpilih.
- Simpan gaya komponen di `public/assets/css/root/components/`. Batasi selektor pada kelas komponen. Ikuti ukuran, padding, margin, gap, dan breakpoint dari panduan masing-masing.
- Untuk penyesuaian khusus halaman yang diminta secara eksplisit, gunakan `public/assets/css/<package>/<halaman>.css`. Contoh [modules.css](../../../public/assets/css/developer/modules.css) dengan lingkup `.developer-modules`.
- Template memuat gaya umum, komponen, lalu halaman. Jangan memuat ulang stylesheet di view. Warisi Poppins dari template dan pertahankan font ikon.
- Periksa perataan header dan body, pencarian, fokus keyboard, serta tampilan desktop dan ponsel. Hindari gaya inline dan gulir horizontal pada halaman.

[Panduan HMVC](hmvc.md)
