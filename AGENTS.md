# Standar hasil pemrosesan

## Format payload

- Susun array payload secara bertingkat. Tulis setiap key, elemen array, serta kurung pembuka dan penutup array bersarang pada baris terpisah dengan indentasi empat spasi per tingkat.
- Aturan format bertingkat ini hanya berlaku untuk payload, seperti `$body` yang dikirim ke SATUSEHAT. Untuk array lain, ikuti format yang sudah digunakan pada bagian kode tersebut.
- Gunakan satu variabel `$body` untuk menyusun payload dan reset dengan `$body = [];` pada awal setiap iterasi kunjungan.

## Format hasil

- Gunakan array asosiatif untuk hasil setiap item. Isi setiap field dengan penugasan per key seperti pada contoh. `status` berisi kode hasil, `message` berisi pesan yang dapat dibaca, dan `upstream_status` berisi status HTTP dari layanan upstream atau `null` jika statusnya tidak tersedia.
- Selalu reset variabel sementara dengan `$result = [];` sebelum mengisi hasil baru. Dalam `foreach`, letakkan reset di awal setiap iterasi, sebelum validasi atau pemanggilan API.
- Satu respons boleh memuat satu atau lebih objek hasil. Untuk batch, simpan setiap objek sebagai satu elemen di daftar `results`. Setiap elemen memiliki ketiga field standar yang sama, termasuk saat status antaritem berbeda.

```php
$batchResults = [];
foreach ($items as $item) {
    $result = [];
    $result['status'] = $item['status'];
    $result['message'] = $item['message'];
    $result['upstream_status'] = $item['upstream_status'] ?? null;

    $batchResults[] = $result;
}

return $this->response->setJSON(['results' => $batchResults]);
```
