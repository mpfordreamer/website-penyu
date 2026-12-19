# Hapus Foto Bertanda X dari Kedua Galeri

## 1. Ringkasan dan tujuan

Hapus foto orang berbaju merah memegang penyu di kolam biru dari galeri beranda dan halaman Galeri. Kedua galeri harus menampilkan 14 foto dengan urutan relatif foto lainnya tetap sama.

## 2. Analisis dan desain teknis

Foto tersebut adalah indeks `4` pada `bulih.gallery`, dengan nama berkas `WhatsApp-Image-2025-03-08-at-15.00.34.jpeg`. Hapus indeks itu dari daftar render kedua galeri. Pertahankan konfigurasi karena foto masih digunakan pada detail kunjungan beranda dan Tentang Kami.

## 3. Perubahan yang diusulkan

| Komponen | Perubahan |
|---|---|
| `resources/views/pages/home.blade.php` | Hapus indeks `4` dari daftar galeri dan rasio portrait galeri. |
| `resources/views/pages/gallery.blade.php` | Terapkan penghapusan yang sama. |
| Tes lokal `BulihContentTest` dan `HomepageLayoutTest` | Sesuaikan jumlah dan urutan foto; verifikasi penghapusan hanya pada galeri. |

Urutan galeri: `[14, 0, 13, 1, 2, 6, 7, 8, 11, 3, 5, 10, 9, 12]`. Komponen foto yang tersedia tetap digunakan. Kedua galeri diperlukan untuk halaman berbeda; tidak perlu menambah abstraksi. Tidak ada perubahan API, tipe, skema, atau dependensi.

## 4. Tahapan implementasi

1. Perbarui kedua daftar galeri agar foto bertanda X tidak dirender.
2. Sesuaikan tes yang tersedia untuk 14 foto per galeri dan 17 foto komponen pada beranda.
3. Verifikasi render, tautan, dan tampilan responsif sebelum menyerahkan perubahan.

## 5. Tes dan verifikasi

### Pemeriksaan awal yang sudah dijalankan

`.tools/php84/php.exe artisan test --compact --filter='BulihContentTest|HomepageLayoutTest'`: 17 tes lulus dan 2 gagal. Kegagalan yang sudah ada terkait jumlah section beranda dan fallback hero.

### Pemeriksaan implementasi

Direncanakan: jalankan tes galeri, kompilasi Blade, dan pemeriksaan browser pada kedua galeri dalam bahasa Indonesia dan Inggris, lebar 390 dan 1440 piksel. Verifikasi foto indeks `4` tetap tampil pada detail kunjungan dan Tentang Kami, tautan foto berfungsi, dan tidak ada overflow baru. Catat Delivery Gate antislop beserta bukti aktual.

## 6. Keputusan, asumsi, dan risiko

- Cakupan mengikuti pilihan pengguna: kedua galeri saja.
- Tidak mengganti foto dengan gambar baru atau menghapus aset dari situs sumber.
- Pertahankan CSS dan metadata foto yang tersedia; periksa perubahan susunan akibat penghapusan.
- Dua kegagalan tes awal dicatat terpisah dari perubahan ini.
