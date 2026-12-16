# Hero foto penuh dan tema otomatis

Revisi terbaru ada pada [landing page reservasi](reservation-landing-page.md). Homepage kini memakai lima section bisnis dan CTA WhatsApp bersama pada header/menu, hero dan penutup. Dokumen di bawah mencatat revisi hero sebelumnya; font, foto utama, palet dan tema otomatisnya tetap digunakan.

## 1. Ringkasan dan tujuan

Hapus opsi Use dark/light theme dan gunakan tema perangkat secara otomatis. Hero mengikuti contoh pemilik: foto close-up penyu memenuhi latar, overlay gelap, judul sans-serif besar, pengantar singkat dan dua aksi rata kiri. Navbar tetap memakai Bulih Bali, EN/ID dan hamburger responsif; galeri editorial tidak berubah.

Kriteria penerimaan: tidak ada kontrol atau preferensi tema manual, hero terbaca pada desktop/ponsel, tombol bekerja, serta gambar utama/fallback gagal tanpa merusak konten.

## 2. Analisis dan desain teknis

Pemilik memilih foto lokal `public/images/penyu.jpg`, 736×416px. Foto ditampilkan sebagai gambar HTML eager/prioritas tinggi dengan dimensi asli. Bingkai hero memenuhi seluruh area menggunakan object-fit cover; fokus tengah pada desktop dan 67% horizontal pada ponsel. Overlay biru laut gelap 72% menjaga teks terang tetap terbaca.

Judul hero memakai Instrument Sans lokal bobot 400, ukuran responsif 51–112px. Tinggi minimum satu viewport; layar pendek dapat menambah tinggi agar teks/tombol tidak terpotong. Bayangan foto konten/galeri dipertahankan, sedangkan hero menjadi latar penuh tanpa bingkai/bayangan.

Arah desain: halaman konservasi penyu untuk pengunjung dan pendukung di Nusa Penida, dengan bahasa visual laut dan foto editorial; ENERGY 2 / RHYTHM 3 / MOTION 1 mengikuti arah sebelumnya. Foto close-up menjadi fokus utama; teks rata kiri memberi urutan baca yang jelas. Sans-serif ringan menjaga keterbacaan di atas detail foto, ruang antarbagian memisahkan judul/pengantar/aksi, dan aksen pasir menandai aksi utama. Overlay seragam melindungi kontras pada seluruh foto. Tidak ada komposisi atau efek tambahan di luar permintaan.

Tema mengikuti prefers-color-scheme melalui CSS. Kode tidak lagi membaca/menyimpan penyu.theme atau memasang atribut tema manual. Nilai lama yang mungkin tersimpan di browser tidak memengaruhi halaman. Animasi masuk hero, menu responsif, bahasa, draf email dan fitur lama tetap bekerja.

## 3. Perubahan dan hasil implementasi

| File/bagian | Perubahan |
|---|---|
| `resources/views/pages/home.blade.php`, `config/bulih.php` | Foto utama close-up, fallback AVIF bawah air lokal, alt bilingual, validasi jalur/MIME/alt yang sudah ada. |
| `public/css/penyu.css` | Hero penuh dengan overlay, tipografi sans-serif dan tombol outline terang; aturan tema manual dan tombol tema dihapus. |
| `resources/views/components/navigation.blade.php`, `navigation-tools.blade.php` | Kontrol tema dihapus; komponen pembungkus navigation-tools dihapus dan pemilih bahasa digunakan langsung. |
| `public/js/appearance.js`, `public/js/penyu.js` | Listener/storage tema dihapus. Inisialisasi masuk hero dipertahankan; gambar yang gagal di browser disembunyikan sehingga latar laut dan teks tetap tampil. |
| `lang/en/bulih.php`, `lang/id/bulih.php`, `lang/en/site.php`, `lang/id/site.php` | Pengantar hero bilingual ditambahkan dan label tema yang tidak lagi digunakan dihapus. |
| `tests/Feature/HomepageLayoutTest.php`, `tests/Feature/BulihContentTest.php` | Tes foto diarahkan pada config Bulih; kasus fallback dan dua aksi hero tanpa kontrol tema ditambahkan. |
| `README.md`, dokumen rencana/audit di `docs/plans/` | Status terbaru dan bukti verifikasi dicatat; dokumen lama diberi penunjuk revisi. |

Judul Save The Turtle dan #protectourturtles dipertahankan. Pengantar Inggris: Learn about sea turtle conservation in Nusa Penida and how you can support our mission. Pengantar Indonesia: Kenali konservasi penyu di Nusa Penida dan cara mendukung misi kami.

Learn More menuju #more. Donate Now menuju halaman Donation. Ponsel menumpuk kedua tombol dengan ruang bagi tombol chat. Halaman Donation tetap berupa kontak donasi, tanpa pembayaran.

Pemeriksaan redundansi: kontrol tema dan pembungkus tanpa fungsi tersisa dihapus, bukan disembunyikan. Satu kelompok navigasi/bahasa terlihat pada setiap breakpoint. Aksi hero memiliki tujuan berbeda: membaca misi dan membuka kontak donasi. Navigasi header/footer dipertahankan karena memberi akses pada awal dan akhir halaman; konten Bulih Bali yang diminta pemilik tetap utuh. Tidak ada API publik atau perubahan skema database.

## 4. Tahapan implementasi

1. **Selesai:** hapus kontrol, storage dan CSS tema manual.
2. **Selesai:** terapkan foto penuh, overlay, tipografi, pengantar dan dua aksi hero.
3. **Selesai:** tes regresi, browser kedua tema, keyboard, fallback dan screenshot. Dokumentasi diperbarui berdasarkan hasil yang benar-benar diperiksa.

## 5. Pengujian dan verifikasi

Pengujian selesai pada 14 Desember 2026: **44 tes Laravel lulus, 1.275 asersi** melalui `.tools/php84/php.exe artisan test --compact`. Blade berhasil dikompilasi melalui `artisan view:cache`; `node --check` pada kedua script aplikasi berhasil. Pencarian source tidak menemukan theme-toggle, data-theme, penyu.theme atau navigation-tools pada JavaScript/CSS/view aplikasi dan label tema yang dihapus.

**120 kombinasi browser lulus:** kelima halaman dalam kedua bahasa/tema perangkat di 320/390/768/1023/1024/1440px. Pemeriksaan membuktikan tema manual lama diabaikan, tidak ada kontrol/atribut tema manual, hero memenuhi area section, tombol berada di dalam hero, metadata sumber benar, dan hamburger hanya terlihat di bawah 1024px. Kontras teks diuji pada kedua tema, termasuk skenario konservatif foto putih di bawah overlay laut 72%.

Klik dan kondisi tambahan yang benar-benar diperiksa:

- Learn More membuka `#more`; Donate Now membuka `/en/donation` pada desktop dan ponsel.
- EN/ID berpindah ke halaman yang sesuai pada kelima halaman, melalui navigasi desktop maupun menu ponsel.
- Menu terbuka melalui Enter, Tab mencapai tautan, Escape menutup dan mengembalikan fokus; skip link memindahkan fokus ke main.
- Perubahan tema perangkat saat halaman terbuka langsung mengubah palet. Tanpa JavaScript, kedua tema perangkat dan aksi anchor tetap bekerja.
- Gambar hero yang diblokir disembunyikan; latar dan dua aksi tetap tampil. Tes backend memeriksa fallback AVIF serta kedua kandidat tidak valid secara terpisah.
- Forced-colors mempertahankan layout dan menyembunyikan foto dekoratif. Error JavaScript/konsol aplikasi **0**; error gambar yang sengaja diblokir, host foto eksternal, dan skrip ad-block browser dipisahkan dari error aplikasi.

Screenshot melalui `design-taste-frontend/scripts/shoot.mjs` sudah ditinjau pada 1440×900 (Inggris), 390×844 (Indonesia), dan 320×568 (Inggris, tema gelap perangkat). Foto penyu, judul/pengantar, tombol dan chat terlihat tanpa bertumpuk. Konten hero tampil lengkap dengan motion normal; matriks browser juga memeriksa kondisi reduced motion. Artefak berada di `.tools/full-bleed-hero/` yang diabaikan Git: `report.json`, `home-1440.png`, `home-390.png`, dan `home-320-short-dark.png`.

Delivery Gate antislop berikut berlaku pada perubahan hero/tema ini, dengan konten sumber dan pilihan pemilik dipertahankan:

- **Hard Gate R-02/R-17/R-18/R-23/R-36/R-38 PASS:** pengantar baru tidak memuat angka, testimoni, klaim atau identitas buatan; foto berasal dari pilihan eksplisit pemilik. Klaim sumber lama dipertahankan sesuai permintaan, bukan dinyatakan telah diverifikasi independen.
- **Hard Gate R-03 PASS:** 120 kombinasi tanpa overflow; screenshot ponsel pendek memperlihatkan aksi utuh dan chat terpisah.
- **Hard Gate R-24/R-26/R-35 PASS:** server berjalan, kedua aksi hero dan perpindahan bahasa benar-benar diklik, menu/skip link bekerja, serta error aplikasi 0. Kontak langsung/formulir halaman lain tidak diubah; pengujian alurnya tetap tercatat pada revisi sebelumnya.
- **Hard Gate R-25/R-34 PASS:** kontras AA dan kedua tema perangkat lulus, termasuk perubahan tema langsung dan preferensi tersimpan yang bertentangan.
- **Hard Gate R-27/R-28 PASS:** gambar utama/fallback tidak valid dan kegagalan browser ditangani tanpa menghapus teks/aksi; tidak ada data asinkron atau FAQ baru yang memerlukan state tambahan.
- **Hard Gate R-32/R-39 PASS:** kontrol native dan nama/alt dipertahankan; ukuran/fokus, keyboard/Escape, skip link, reduced motion, forced-colors dan tanpa JavaScript diperiksa.
- **Hard Gate R-33/R-37/R-40 PASS:** perubahan langsung pada Blade/CSS/JavaScript, arah pemilik tercatat, foto HTML memiliki dimensi asli serta eager/fetchpriority high; tidak ada dependensi/script pihak ketiga baru atau skor performa yang dibuat-buat.
- **Purpose-Gate R-01/R-04/R-06/R-07/R-08/R-09/R-10/R-12/R-13/R-14/R-19/R-22 PASS:** overlay menjaga keterbacaan, sans-serif mendukung judul foto, aksen pasir menandai aksi utama; bayangan hijau foto konten tetap sesuai permintaan. Tidak ada ikon, badge, ilustrasi, grid latar, blur, glow atau animasi dekoratif baru; hero latar tidak memakai bayangan.
- **Liveliness PASS:** ENERGY 2 / RHYTHM 3 / MOTION 1 dan alasannya tercatat; foto penyu menjadi fokus, ruang memisahkan informasi, aksen pasir dan palet laut memberi identitas, sedangkan susunan editorial halaman lain dipertahankan.
- **Craftsmanship C-1/C-2/C-3/C-4/C-5 PASS:** perubahan memiliki alasan, aksi berfungsi, tidak ada section pengisi, kondisi gagal/tema/breakpoint diperiksa, dan pengantar tidak menambahkan klaim buatan.
- **Quality Locks R-05/R-11/R-15/R-16/R-20/R-21/R-29/R-30/R-31 PASS untuk cakupan revisi:** komposisi mengikuti pilihan pemilik dan identitas konservasi; sistem tombol, radius, palet dan tipografi digunakan kembali. Learn More dan kata sumber dipertahankan sebagai pilihan eksplisit pemilik; tema mengikuti perangkat. Alasan foto, tipografi, spacing, warna dan aksi tercatat.

Finish gate otomatis skill desain dijalankan dan menghasilkan **GATE: OFF (no build active)**. Ini bukan kelulusan gate otomatis. Audit sebelumnya berakhir dengan 38 temuan terbuka; rinciannya tetap tersedia pada [audit UI](bulih-bali-ui-audit.md). Gate tidak di-reset dan file kit tidak diedit. Pemeriksaan performa produksi/Web Vitals tidak dilakukan ulang pada revisi ini.

## 6. Keputusan, asumsi, dan risiko

Semua pilihan utama dikonfirmasi pemilik: tema otomatis, close-up penyu lama, layout seperti contoh dengan identitas Bulih Bali dan pengantar singkat. Rencana memakai antislop selama pengerjaan dan ponytail full. Tidak ada foto, font, dependensi, API atau skema database baru.

Foto 736×416px dapat terlihat lembut ketika diperbesar di desktop; pembesaran ini merupakan pilihan eksplisit pemilik. Dimensi sumber tetap dicatat dengan benar. Fallback AVIF 980×653px digunakan jika foto utama tidak valid; jika keduanya tidak valid, hero memakai latar laut dengan teks dan aksi tetap tersedia.

Isi halaman lain, galeri editorial, palet laut dan kontak dipertahankan. Tidak ada perubahan .env, penerbitan website atau pengiriman pesan. Hak media dan klaim sumber tidak diverifikasi ulang dalam revisi ini.
