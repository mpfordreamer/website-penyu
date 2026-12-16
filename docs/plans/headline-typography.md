# Gaya headline Instrument Serif

Perapian terbaru tercatat pada [perapian tampilan alami](natural-display-refinement.md). Font tetap; ukuran judul proses, langkah dan footer disesuaikan untuk hierarki, serta H1 ponsel pendek menjadi 36px.

Revisi terbaru ada pada [palet, grid dan bab sticky Compass](compass-reference-layout.md). Font H1–H4 tetap Instrument Serif 400 normal; hasil di bawah mencatat verifikasi tipografi sebelum revisi layout/palet tersebut.

## 1. Ringkasan dan tujuan

Seluruh headline H1–H4 di website mengikuti gaya judul Plan Your Visit with Clear Information: Instrument Serif, bobot 400, gaya normal. Ukuran tiap tingkat, line-height, margin dan lebar tetap. Body, navigasi, tombol, label formulir, struktur section dan konten tidak diubah.

## 2. Analisis dan desain teknis

Pemeriksaan critical-thinking mengidentifikasi judul contoh sebagai H2 dengan Instrument Serif 400. Font tersebut sudah tersedia lokal dan dimuat dengan font-display swap. Hero sebelumnya memakai Sans, sedangkan H3, H4 langkah dan footer memiliki aturan Sans/bobot berbeda.

Asumsi cakupan seluruh H1–H4 mengikuti kata semua headline; pengguna kemudian meminta implementasi rencana tersebut. Alternatif H1/H2 saja tidak digunakan. Jika pengguna mempersempit cakupan, aturan heading kecil perlu ditinjau kembali. Tidak ditemukan bias atau kesesatan penalaran yang relevan; pilihan didukung oleh contoh yang dapat ditelusuri dalam kode.

Pendekatan: satu aturan font bersama dan penghapusan override yang bertentangan. Keluarga serif memberi karakter editorial yang konsisten; hierarki ukuran mempertahankan perbedaan judul halaman, section, kartu dan langkah. Fallback Georgia/serif yang sudah tersedia tetap. Tidak ada font, dependensi, API atau skema baru.

## 3. Perubahan dan hasil implementasi

| Bagian | Perubahan |
|---|---|
| `public/css/penyu.css` | Aturan H1–H4 Serif 400 normal; font hero mengikuti aturan bersama; shorthand H3/footer diganti dengan ukuran/line-height; bobot khusus H4 dihapus. |
| `.tools/reservation-landing/review.cjs` | Ekspektasi hero menjadi Serif; computed style semua H1–H4 diperiksa untuk font, bobot dan gaya. Runner merupakan artefak pemeriksaan yang diabaikan Git. |
| README dan rencana sebelumnya | Penunjuk revisi terbaru dan hasil verifikasi ditambahkan. |

Perubahan tidak menambahkan judul atau salinan teks. Font heading ditetapkan sekali; komponen yang berbeda mempertahankan aturan ukuran masing-masing. Navigasi header/footer dan CTA yang diperlukan tetap pada posisi sebelumnya. Template email tidak menggunakan CSS website dan tidak termasuk perubahan ini.

## 4. Tahapan implementasi

1. **Selesai:** aturan font bersama dan pembersihan override.
2. **Selesai:** browser, screenshot dan dokumentasi hasil akhir.

## 5. Pengujian dan verifikasi

Sudah dijalankan: `node --check .tools/reservation-landing/review.cjs` berhasil; `.tools/php84/php.exe artisan test --compact --filter=LocalizedPagesTest` menghasilkan **3 tes lulus, 79 asersi**. Rangkaian 45 tes/1.552 asersi pada revisi reservasi adalah baseline sebelumnya, bukan pengujian ulang revisi CSS ini.

**120 kombinasi browser lulus:** lima halaman × dua bahasa × dua tema × lebar 320/390/768/1023/1024/1440px. Computed style seluruh H1–H4, termasuk footer dan dialog, menggunakan Instrument Serif, bobot 400 dan gaya normal. Struktur lima section, kontrol, kontras AA, tanpa overflow dan jarak chat juga lulus. Halaman legacy/error mengikuti aturan CSS bersama berdasarkan inspeksi pemanggil; tes halaman tetap berhasil.

Sebanyak **40 klik tercatat**: CTA header/menu/hero/penutup serta chat menuju WhatsApp yang benar dengan koneksi keluar diblokir; navigasi/bahasa mempertahankan tujuan, detail menuju #visit-details, dan panduan/galeri membuka halaman sesuai bahasa. Keyboard/Enter/Tab/Escape, skip link, gambar gagal, tanpa JavaScript, forced-colors dan perubahan tema perangkat langsung tetap lulus. Error JavaScript/konsol aplikasi **0**, pesan nyata terkirim **0**. Error gambar yang sengaja diblokir, host foto dan skrip ad-block browser dipisahkan dari error aplikasi.

Screenshot terbaru sudah ditinjau pada 1440×900, 390×844 dan 320×568: hero, heading section, kartu, langkah dan footer mempunyai karakter serif yang sama, dengan ukuran bertingkat. Tidak ada clipping atau tabrakan dengan CTA/chat. Pada layar pendek, hero dapat bertambah tinggi. Artefak berada di `.tools/headline-typography/` (screenshot dan report.json); runner berada di `.tools/reservation-landing/review.cjs`. Kedua folder diabaikan Git.

Delivery Gate antislop untuk revisi tipografi:

- **Hard Gate PASS (R-03/R-24/R-25/R-26/R-32/R-34/R-35/R-39):** 120 kombinasi, computed style semua heading, kontras, 40 klik, keyboard dan kondisi aksesibilitas lulus; screenshot desktop/ponsel ditinjau dan error aplikasi 0.
- **Hard Gate PASS (R-02/R-17/R-18/R-23/R-27/R-28/R-33/R-36/R-37/R-38/R-40) untuk cakupan perubahan:** tidak ada copy, angka, testimoni, kontrol, media atau klaim baru. Font berasal dari contoh pengguna dan aset lokal yang sudah ada; perubahan langsung pada CSS. Fallback/kondisi UI tetap diperiksa; tidak ada angka performa yang dibuat-buat.
- **Purpose-Gate PASS:** R-06/R-31, serif 400 dipilih agar headline mengikuti karakter contoh dan didefinisikan sekali; ukuran serta line-height tetap mendukung hierarki. Teknik visual lain tidak ditambahkan atau diubah.
- **Liveliness PASS:** ENERGY 2 / RHYTHM 3 / MOTION 1 tetap; serif menjadi motif judul bersama, sementara foto, komposisi dan aksen CTA dipertahankan.
- **Craftsmanship/Quality PASS:** satu aturan font menghilangkan override, seluruh tingkat heading konsisten dan tidak ada pengulangan konten/komponen baru. Resilience dan fungsi tetap lulus; tidak ada klaim buatan.

Gate otomatis skill desain menghasilkan **GATE: OFF (no build active)**. Ini bukan kelulusan otomatis. Temuan audit sebelumnya tetap pada dokumen audit lama dan tidak di-reset atau diklaim terselesaikan. Performa lapangan serta penerbitan tidak diuji pada revisi ini.

## 6. Keputusan, asumsi, dan risiko

Metode: critical-thinking pada penentuan cakupan, antislop during berdasarkan pilihan sesi, dan ponytail full pada implementasi. ENERGY 2 / RHYTHM 3 / MOTION 1 tetap mengikuti arah landing page; font serif menjadi motif tipografi headline.

Risiko yang diperiksa adalah perubahan pemenggalan teks, tinggi judul kartu, dan posisi CTA pada ponsel. Warna, foto, tipe body, ukuran heading, data dan alur reservasi tidak berubah. Tidak ada perubahan .env, penerbitan atau pengiriman pesan.
