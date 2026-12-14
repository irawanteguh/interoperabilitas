# CSS halaman HMVC

- Sebelum mengubah tampilan, baca [indeks desain](../../design/README.md) dan panduan komponen terkait. Buat hanya CSS yang diminta.
- Simpan tema dan palet di `public/assets/css/root/general/`. Gunakan variabel [template-colors.css](../../../public/assets/css/root/general/template-colors.css) untuk keadaan normal, hover, fokus, aktif, dan terpilih.
- Simpan gaya komponen di `public/assets/css/root/components/`. Batasi selektor pada kelas komponen. Ikuti ukuran, padding, margin, gap, dan breakpoint dari panduan masing-masing.
- Untuk penyesuaian khusus halaman yang diminta secara eksplisit, gunakan `public/assets/css/<package>/<halaman>.css`. Contoh [modules.css](../../../public/assets/css/developer/modules.css) dengan lingkup `.developer-modules`.
- Template memuat gaya umum, komponen, lalu halaman. Jangan memuat ulang stylesheet di view. Warisi Poppins dari template dan pertahankan font ikon.
- Periksa perataan header dan body, pencarian, fokus keyboard, serta tampilan desktop dan ponsel. Hindari gaya inline dan gulir horizontal pada halaman.

[Panduan HMVC](hmvc.md)
