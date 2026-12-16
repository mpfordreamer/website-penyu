# Navigasi responsif dan foto editorial

Revisi terbaru 14 Desember 2026 ada pada [hero foto penuh dan tema otomatis](full-bleed-hero-system-theme.md). Kontrol tema dihapus, tema mengikuti perangkat, dan hero memakai foto close-up penyu sebagai latar penuh. Hasil pemeriksaan di bawah mencatat revisi navigasi/foto sebelumnya.

## 1. Ringkasan dan tujuan

Hamburger hanya tampil pada layout responsif di bawah 1024px. Desktop menampilkan navigasi, EN/ID, dan tombol tema langsung di header. Foto tampil editorial dengan rasio dan ukuran yang mengikuti subjek; seluruh 15 foto galeri tetap tersedia sekali.

Kriteria penerimaan: hanya satu kelompok kontrol navigasi terlihat pada setiap ukuran, bahasa/tema tetap bekerja, tidak ada overflow atau fokus pada kontrol tersembunyi, foto tidak terdistorsi atau diperbesar melebihi sumbernya, dan galeri mempertahankan tautan/alt/kredit sumber.

## 2. Analisis dan desain teknis

Antislop selama pengerjaan dan ponytail full digunakan sesuai instruksi sesi. Website menggunakan Blade, CSS dan JavaScript tanpa dependensi baru. Komponen kontrol bersama menghindari duplikasi logika; breakpoint CSS dan JavaScript sama-sama 64rem. Tema tersimpan dan perlindungan formulir yang belum dikirim tetap mengikuti logika sebelumnya.

Dimensi asli 15 foto dicatat pada konfigurasi. Contoh: foto pendirian 500×375px, pelepasliaran 800×460px, perawatan 1200×1600px, dan foto utama bawah air 980×653px. Bingkai mendukung 4:3, 3:2, 16:9 dan 3:4; metadata HTML mengikuti sumber dan tinggi bingkai sudah tersedia sebelum gambar selesai dimuat.

Arah desain tetap konservasi penyu dengan palet laut, tipografi Instrument, dan bayangan hijau lembut. ENERGY 2 / RHYTHM 3 / MOTION 1. Variasi foto mengikuti kegiatan dan resolusi sumber; tidak ada efek acak atau aset baru. Satu momen pengembangan foto per halaman dipertahankan.

## 3. Perubahan dan hasil implementasi

| Bagian | Hasil |
|---|---|
| Navigasi dan kontrol bersama | Desktop menampilkan EN/ID dan tema; hamburger/menunya hanya terlihat di bawah 1024px. Label bahasa ringkas memiliki nama aksesibel lengkap. Daftar halaman didefinisikan sekali. |
| JavaScript | Semua tombol tema disinkronkan. Menu ditutup saat masuk ke desktop; fokus yang berasal dari menu dipindahkan ke navigasi desktop. |
| Komponen foto/config | Dimensi asli, variasi rasio dan prioritas foto pembuka. Fallback, alt bilingual, zoom, bayangan dan fokus tetap bekerja. |
| Halaman konten | Misi Home 3:2, inisiatif 16:9, pembuka About memakai foto pelepasliaran lebar, perawatan About vertikal maksimal 420px, penutup About maksimal 555px, Donation 3:2, Contact vertikal maksimal 320px. |
| Galeri | Foto utama tetap indeks 14; foto pendukung dikelompokkan menurut kegiatan dengan susunan di bawah. Ponsel menggunakan satu kolom. |
| Tes/dokumentasi | Tes galeri diperbarui untuk urutan dan metadata sumber. Instruksi global ditambah aturan anti-duplikasi bagi seluruh rencana. |

| Kelompok galeri | Indeks sumber | Susunan desktop |
|---|---|---|
| Penyu di pantai | 0, 13 | Foto besar dan pendukung |
| Komunitas | 1, 2, 3 | Tiga foto landscape |
| Perawatan | 4, 6 | Dua portrait |
| Kegiatan pesisir | 5, 10 | Dua landscape |
| Telur/dokumentasi | 7, 9, 12 | Portrait di kiri, dua landscape di kanan |
| Foto satwa lain dari sumber | 8, 11 | Dua portrait |

Urutan keseluruhan: `14, 0, 13, 1, 2, 3, 4, 6, 5, 10, 7, 9, 12, 8, 11`. Tidak ada foto yang dihapus atau digandakan.

## 4. Tahapan implementasi

1. **Selesai:** navigasi responsif dan kontrol bahasa/tema bersama.
2. **Selesai:** variasi bingkai, metadata dimensi dan komposisi halaman.
3. **Selesai:** kelompok galeri dan pembaruan tes.
4. **Selesai:** 120 kombinasi, interaksi, keyboard, kontras dan animasi foto lulus. Screenshot desktop/ponsel sudah ditinjau. Instruksi global anti-duplikasi tersimpan dengan cadangan sebelumnya.

## 5. Pengujian dan verifikasi

Selesai: **42 tes Laravel lulus, 1.219 asersi**. Blade berhasil dikompilasi dan sintaks JavaScript valid. Pemeriksaan struktur galeri memverifikasi 15 foto, urutan baru, tautan asli, alt bilingual dan dimensi sesuai konfigurasi.

Selesai: **120 kombinasi browser lulus** pada lima halaman, dua bahasa, dua tema, serta lebar 320/390/768/1023/1024/1440px. Pemeriksaan memverifikasi visibilitas hamburger dan kontrol desktop yang saling eksklusif, satu kontrol tema yang terlihat, tidak ada overflow, ID unik, metadata dan batas ukuran sumber foto. Pemeriksaan pertama menemukan pembesaran foto pendirian pada tablet; batas 500px kemudian diperbaiki untuk semua ukuran dan pemeriksaan ulang berhasil.

Selesai: pergantian tema dua arah pada kedua tampilan dengan label semua tombol tersinkron, pergantian bahasa pada seluruh halaman, fokus ketika menu terbuka berpindah dari 1023px ke 1024px, seluruh 15 foto berhasil didecode, fallback gambar tanpa bayangan, forced-colors, dan navigasi/bahasa tanpa JavaScript. Error JavaScript/konsol aplikasi **0**; error skrip ad-block yang disisipkan browser dipisahkan. Tidak ada pesan dikirim.

Pemeriksaan aksesibilitas lanjutan juga lulus: Enter/Space/Tab/Shift+Tab/Escape, pemulihan fokus, skip link, kontras teks pada kelima halaman dalam kedua bahasa/tema, navigasi dan kontak langsung tanpa JavaScript, forced-colors dan reduced motion. Animasi hero dan momen foto selesai pada seluruh halaman di 390/1440px; foto footer berhasil dimuat setelah digulir ke layar. Gambar yang diblokir menampilkan fallback dan mempertahankan tautan aslinya.

Screenshot galeri desktop 1440px dan ponsel 390px sudah ditinjau, termasuk header, foto portrait perawatan, dan kelompok telur/dokumentasi. Foto tidak terdistorsi, wajah/penyu utama terlihat, dan kelompok mobile tersusun satu kolom. Foto pendirian dibatasi 500px pada semua ukuran. Bukti pemeriksaan berada pada folder `.tools/responsive-editorial/` yang diabaikan Git.

Pemeriksaan antislop untuk perubahan ini:

- **R-03 PASS:** 120 kombinasi browser tanpa overflow; kontrol desktop/responsif saling eksklusif.
- **R-23 PASS:** foto berasal dari sumber yang diminta pemilik; tidak ada aset baru atau angka/testimoni baru.
- **R-24/R-26 PASS:** navigasi dan perpindahan bahasa menuju halaman yang benar; tema berubah dua arah; menu membuka/menutup dan memulihkan fokus.
- **R-25/R-34 PASS:** kontras dan kedua tema diperiksa pada kelima halaman.
- **R-32/R-39 PASS:** keyboard, skip link, fokus saat resize, nama aksesibel, elemen native dan reduced motion berhasil.
- **R-33 PASS:** perubahan berada langsung pada Blade/CSS/JavaScript, bukan skrip yang menambal tampilan saat runtime.
- **R-35 PASS:** server lokal dijalankan; tes, browser dan pemeriksaan konsol dijalankan; error aplikasi 0.
- **R-40 PASS:** seluruh foto memiliki dimensi sumber dan bingkai yang sudah disediakan; foto pembuka eager/prioritas tinggi, foto pendukung lazy. Tidak ada angka performa baru yang diklaim.
- **Purpose/Liveliness/Quality PASS untuk revisi:** alasan komposisi dan bayangan tercatat; foto dikelompokkan menurut kegiatan, tipografi/palet tetap konsisten, satu kelompok kontrol terlihat pada tiap ukuran, dan seluruh foto galeri unik.

Finish gate skill desain mengembalikan **GATE: OFF (no build active)** karena audit sebelumnya telah ditutup. Status ini tidak dianggap sebagai kelulusan baru. Daftar 38 temuan lama tetap tersedia dalam [audit UI sebelumnya](bulih-bali-ui-audit.md). Tidak ada file kit yang diedit.

## 6. Keputusan, asumsi, dan risiko

Pemilik memilih foto editorial rapi. Penempatan kontrol desktop langsung di header mengikuti rencana yang disetujui. Foto galeri dikelompokkan menurut kegiatan; sumber dan isi Bulih Bali tetap dipertahankan. Pengulangan header/footer mempunyai fungsi berbeda dan tidak dihapus hanya karena labelnya sama.

Aturan global baru mewajibkan setiap rencana memeriksa konten, kontrol dan komponen yang berulang tanpa nilai tambahan, menggunakan kembali logika yang tersedia, dan menjelaskan pengulangan yang diperlukan. Konten yang secara eksplisit diminta pemilik tetap dipertahankan.

Tidak ada perubahan API, database, `.env`, pembayaran, penerbitan website atau pengiriman pesan. Ketersediaan gambar tetap bergantung pada host referensi. Pemeriksaan SMTP dan formulir produksi tetap di luar revisi ini.
