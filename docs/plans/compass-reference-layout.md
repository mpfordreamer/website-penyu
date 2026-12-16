# Palet, grid, dan bab sticky Compass untuk Bulih Bali (place)

Revisi setelah implementasi ini ada pada [perapian tampilan alami](natural-display-refinement.md): hero 1920×1280, foto bab `[4, 2, 0]`, dokumentasi `[7, 1, 13, 5, 12]`, Gallery penuh tanpa sel kosong, serta CTA pada viewport pertama ponsel pendek. Palet, font, struktur dan logika sticky tetap. Hasil berikut mencatat baseline sebelum perapian tersebut.

## 1. Ringkasan dan tujuan

Implementasi 15 Desember 2026 mengikuti referensi `reference/2164_compass/2164_compass/index.html` secara lebih dekat: hero penuh, pengantar editorial, bab fotografi sticky, grid rapat, dan footer empat kolom. Pengguna memilih palet Compass yang sama pada perangkat bertema terang maupun gelap, serta bab dengan foto sticky. Implementasi telah selesai.

Lima section tetap berurutan: `hero`, `more`, `visit-details`, `visit-proof`, `reserve`. Konten Bulih Bali, Instrument Serif 400 normal untuk H1–H4, Sans pada body/kontrol, foto yang tersedia, halaman pendukung dan alur reservasi WhatsApp tetap. Kriteria penerimaan: palet konsisten, grid sesuai breakpoint referensi, foto tidak digandakan, semua bab dapat dibaca, menu hanya di bawah 1024px, satu pemilih bahasa/chat, dan CTA menuju tujuan nyata.

## 2. Analisis dan desain teknis

Repository memakai Laravel 13, Blade, CSS dan JavaScript biasa. Komponen `bulih-photo`, `reservation-link`, `navigation` dan `bulih-banner` digunakan kembali. Folder reference berisi homepage Compass dan timer; timer tidak dipakai. Source, breakpoint, grid, serta perilaku referensi diperiksa sebelum implementasi.

Metode: **design-taste-frontend**, **antislop-ui**, **antislop-code**, antislop **during** berdasarkan pilihan sesi, dan ponytail **full**. Arah ENERGY 2 / RHYTHM 3 / MOTION 2: foto dan teks memimpin komposisi; crossfade hanya membantu mengikuti bab yang sedang dibaca.

Token bersama memakai halaman `#F7F9FC`, surface `#FFFFFF`, teks/slate `#0F172A`, aksen `#0047AB`, hover `#0055CC`, teks sekunder `#64748B`, garis `#E2E8F0`, dan hover sekunder `#0047AB1A`. Override dark dihapus; CSS dan metadata memakai `color-scheme: light`, metadata theme-color memakai glacier. Preferensi manual lama tidak memengaruhi tampilan. Forced-colors tetap mengikuti kebutuhan aksesibilitas sistem.

Gutter mengikuti referensi, `clamp(1.5rem, 4vw, 4rem)`, dengan bidang isi selebar viewport. Pengantar dibatasi 60ch. Hero tetap rata kiri bawah, memakai judul maksimum 14ch dan overlay slate 72% agar teks terbaca. Header homepage transparan setelah enhancement di awal, solid slate setelah scroll melewati 80px, dan solid tanpa JavaScript. Header halaman lain tetap sticky.

Bab sticky memakai satu `IntersectionObserver`, aktif di atas 1024px, dengan tinggi viewport minimal 600px, tanpa reduced motion atau forced-colors. Tiga figure yang sudah dirender dipindahkan ke satu stage, tanpa cloning. Foto aktif mengikuti bab terdekat dengan tengah viewport, dengan crossfade 1,2 detik. Mask glacier di kiri dan batas teks 44% viewport menjaga keterbacaan. Foto tidak aktif inert dan disembunyikan dari accessibility tree; seluruh teks bab tetap tersedia.

Ketika tautan foto mendapat fokus, foto aktif ditahan sampai fokus keluar. Resize/media change memulihkan figure ke tempat asal dan membersihkan observer; fokus pada tautan foto dipertahankan. Pada layar kecil, reduced motion, viewport pendek, tanpa JavaScript atau IntersectionObserver, setiap foto tetap bersama babnya dalam layout statis. Komponen foto yang sama menangani kegagalan gambar dan tautan sumber.

Kit `photo-chapters` diperiksa, tetapi memakai panel/wipe yang berbeda dari referensi. Native enhancement dipilih agar sesuai Compass tanpa menyalin skrip referensi atau mengubah kit. Tidak ada dependensi atau API backend baru.

## 3. Perubahan yang diterapkan

| File/bagian | Hasil |
|---|---|
| `public/css/penyu.css` | Palet tetap, gutter, hero, pengantar, stage/mask, grid foto, footer dan breakpoint; varian pasir, tema gelap dan aturan grid lama dihapus. |
| `public/js/penyu.js` | Enhancement bab, fokus, resize dan pemulihan statis; fungsi bahasa, menu, formulir serta fallback tetap. |
| `resources/views/pages/home.blade.php` | Lima section tetap; pengantar menjadi blok teks, tiga foto bab dan lima foto dokumentasi. |
| `resources/views/pages/gallery.blade.php` | Semua 15 foto menjadi satu grid, tanpa wrapper kelompok lama. |
| `resources/views/layouts/app.blade.php` | Metadata terang tetap, footer Brand/Menu/Kontak/Alamat; alamat dipindahkan, tanpa duplikasi. |
| `resources/views/components/bulih-banner.blade.php` | CTA memakai tombol utama bersama, tanpa varian pasir. |
| `tests/Feature/HomepageLayoutTest.php`, `BulihContentTest.php` | Urutan/count foto baru, Gallery tunggal dan metadata tema. |
| Dua runner di `.tools/` | Palet/grid, 160 kombinasi, perilaku sticky/fokus/fallback, klik sumber foto dan screenshot akhir. Artefak diabaikan Git. |
| README dan dokumen sebelumnya | Penunjuk hasil terbaru; verifikasi lama tetap diberi konteks sebagai riwayat. |

Tiga foto bab memakai `[0, 2, 13]`. Foto dokumentasi memakai `[7, 1, 4, 5, 12]`, dengan foto pertama membentang dua baris. Foto pengantar dipindahkan ke dokumentasi. Delapan sumber homepage tetap berbeda; hero dan foto pantai penutup juga tetap. Cropping foto indeks 4 di dokumentasi disesuaikan ke `50% 35%` agar wajah pengunjung terlihat.

Gallery mempertahankan urutan `[14, 0, 13, 1, 2, 3, 4, 6, 5, 10, 7, 9, 12, 8, 11]`; semua sumber, alt, dimensi dan tautan tetap. Grid memakai tiga kolom di atas 1024px, dua kolom pada layar lebih kecil, dan gap 6px. Tinggi baris `clamp(180px, 20vw, 280px)`, menjadi `clamp(140px, 30vw, 200px)` di bawah 681px. Foto pertama dan portrait membentang dua baris. Tidak memakai dense flow yang dapat mengubah urutan keyboard.

Footer memakai rasio `1.5fr repeat(3, 1fr)` desktop, dua kolom mulai 681px, satu kolom di bawahnya. Background slate, judul putih, tautan putih 70%/hover putih, dan garis putih 10%. CTA serta chat cobalt; CTA pada hero/band memiliki border putih. Bayangan ringan slate/tepi cobalt dipertahankan pada foto pendukung, sedangkan grid dan stage tampil datar.

Konten produk, harga, statistik dan testimoni tidak ditambahkan. Newsletter, timer, tautan kosong dan konten perjalanan Compass tidak dipakai. Header desktop/menu mobile menampilkan navigasi secara saling eksklusif. Navigasi footer dan CTA di header/menu, hero serta penutup tetap diperlukan pada posisi berbeda, memakai komponen/URL yang sama. Pemilih bahasa dan chat masing-masing tetap satu.

Antislop-code hanya meninjau komentar pada bagian terdampak. Komentar fallback, privasi, fokus, keterbatasan foto, dan lisensi tetap; komentar foto lama diperbarui agar menjelaskan clipping, bukan warna hijau yang sudah dihapus. Perubahan fungsional di atas dilakukan untuk kebutuhan layout, bukan sebagai pembersihan komentar. Kit dan folder reference tidak diedit.

## 4. Tahapan implementasi

1. **Selesai:** inspeksi referensi, komponen, pemanggil, skill dan keputusan pengguna.
2. **Selesai:** token/palet, gutter, pengantar, dokumentasi, Gallery dan footer.
3. **Selesai:** bab sticky dengan dasar statis, fokus dan pemulihan media/resize.
4. **Selesai:** tes, kompilasi, browser, screenshot serta perbaikan cropping.
5. **Selesai:** dokumentasi dan Delivery Gate untuk cakupan revisi.

## 5. Pengujian dan verifikasi

Sudah dijalankan:

- `.tools/php84/php.exe artisan test --compact`: **45 tes lulus, 1.644 asersi**. Mencakup struktur, CTA/fallback, foto, Gallery 15 sumber, metadata bilingual, dan kompatibilitas fitur lama.
- `.tools/php84/php.exe artisan view:cache`: Blade berhasil dikompilasi.
- `node --check` pada JS aplikasi dan kedua runner: sintaks valid.
- Preview lokal memakai server yang sudah berjalan pada `http://127.0.0.1:8080`; tidak menjalankan atau menghentikan server lain.

Runner utama menghasilkan **160 kombinasi lulus**: lima halaman × EN/ID × preferensi perangkat terang/gelap × lebar 320/390/680/768/1023/1024/1025/1440px. Palet tetap glacier, color-scheme light, metadata, grid 3/2 kolom dan gap 6px, footer 4/2/1 kolom, heading Instrument Serif 400 normal, kontrol minimum 44px, kontras AA dan tanpa overflow diperiksa. Header, satu pemilih bahasa, menu breakpoint, dua CTA main serta urutan lima section tetap lulus.

**40 klik tercatat** pada runner utama: CTA header/menu/hero/penutup dan chat menuju URL WhatsApp benar, navigasi serta bahasa menuju rute sesuai, detail menuju `#visit-details`, panduan dan Gallery menuju halaman yang benar. Koneksi keluar untuk kontak diblokir: **0 pesan dikirim**. Keyboard, Escape, skip link, fokus keluar menu, gambar gagal, tanpa JavaScript, forced-colors, dan palet tetap setelah perubahan tema perangkat juga lulus. Error JavaScript/konsol aplikasi **0** pada runner ini; error foto yang disengaja/host sumber serta skrip ad-block dipisahkan dari error aplikasi.

Runner terfokus menghasilkan delapan pemeriksaan foto akhir lulus, serta pemeriksaan sticky EN/ID: bab 0→1→2→1→0, satu foto aktif, posisi sticky, fokus ditahan/dilepas, resize dengan fokus dipertahankan, reduced motion, viewport pendek dan breakpoint 1024/1025. Kontras konservatif pada tepi mask di 1025px memenuhi AA. Tanpa JavaScript/IntersectionObserver, ketiga foto tetap bersama bab. Gambar aktif yang diblokir mempertahankan tautan sumber, judul bab dan CTA.

**Enam klik foto sticky** benar-benar membuka URL sumber pada kedua bahasa. Total **46 klik** tercatat pada dua runner. Tidak ada pengiriman pesan. Pemeriksaan tidak mengirim ulang formulir Contact atau inquiry lama; fungsi tersebut tetap dan diperiksa melalui tes/inspeksi yang relevan.

Satu run tambahan sempat berhenti karena fokus masih berada pada foto setelah resize, sehingga pergantian memang ditahan. Urutan tes diperbaiki untuk memindahkan fokus sebelum pemeriksaan bab berikutnya; run akhir lulus. Tidak ada perubahan produk untuk melewati asersi tersebut.

Screenshot **14 viewport** dan **tiga homepage penuh** ditinjau: desktop 1440×900, ponsel 390×844, serta 320×568 dengan preferensi tema gelap; palet tetap Compass. Foto sticky, mask/teks, pengantar, grid, footer dan empat halaman pendukung ditinjau. Pada ponsel pendek, hero dapat bertambah tinggi dan CTA berada di bawah lipatan pertama. Artefak berada di `.tools/compass-layout/`; laporan matriks/40 klik berada di `.tools/reservation-landing/report.json`.

### Delivery Gate antislop

Status berikut berlaku pada perubahan layout, warna dan perilaku revisi ini, bukan audit ulang semua konten sumber.

| Item | Status dan bukti |
|---|---|
| R-02/R-17/R-18/R-36/R-38 | **PASS untuk revisi:** tidak ada copy produk, angka, testimoni, identitas atau klaim baru. Em dash/klaim sumber lama yang diminta tetap bukan hasil pembersihan atau verifikasi independen. |
| R-03 | **PASS:** delapan lebar tanpa overflow, kontrol 44px, hero/chat terpisah; screenshot desktop/ponsel ditinjau. |
| R-23/R-37 | **PASS:** palet dan sticky dipilih pengguna; foto tersedia digunakan tanpa aset generasi. |
| R-24/R-26 | **PASS untuk kontrol terdampak:** tujuan navigasi/CTA dan enam sumber foto dibuktikan lewat klik; menu/anchor bekerja. Kontak tidak diklaim telah mengirim pesan. |
| R-25 | **PASS dalam pemeriksaan:** kontras AA 160 kombinasi, foreground alpha footer diperhitungkan, dan tepi mask 1025px diuji konservatif. |
| R-27 | **PASS:** fallback gambar hero/konten/sticky tetap mempunyai teks dan tindakan; dimensi/rasio memesan ruang. Tidak ada alur data baru. |
| R-28 | **PASS:** tidak menambah FAQ generik. |
| R-32 | **PASS:** native controls, keyboard/Escape/skip link, fokus menu, fokus foto dan pemulihan resize diperiksa. |
| R-33 | **PASS:** perubahan langsung pada source Blade/CSS/JS; tidak memakai skrip untuk menambal source/CSS. |
| R-34 | **PASS:** kedua preferensi perangkat memakai palet yang sama; reduced motion dan forced-colors tetap bekerja. |
| R-35 | **PASS dalam cakupan revisi:** app berjalan, tes/build lulus, 46 klik tercatat, screenshot ditinjau dan runner utama mencatat error aplikasi 0. |
| R-39 | **PASS:** heading, native link/menu, accessible name/alt, fokus, ukuran kontrol serta metadata diperiksa; foto tidak aktif inert. |
| R-40 | **PASS mekanisme:** dimensi/rasio tersedia, hero eager/high priority, foto lain lazy, font lokal swap, tanpa skrip pihak ketiga baru. Performa lapangan tidak diukur. |
| Purpose R-01/R-04/R-06/R-07/R-08/R-09/R-10 | **PASS:** warna berasal dari Compass yang dipilih pengguna; font dan chat tetap sesuai identitas/fungsi. Tidak menambah grid dekoratif, badge, panah, blur atau ikon generik. |
| Purpose R-12/R-13/R-14/R-19/R-22 | **PASS:** foto pendukung mendapat tepi/bayangan ringan, stage/grid datar; pergantian foto menjelaskan bab, tanpa loop, kartu seragam atau ilustrasi baru. |
| Liveliness | **PASS:** ENERGY 2/RHYTHM 3/MOTION 2; hero penyu, narasi sempit, stage fotografi, grid dan band CTA membentuk ritme; serif dan cobalt menjadi motif bersama. |
| C-1..C-5 | **PASS dalam revisi:** alasan desain tertulis, kontrol berfungsi, section berasal dari kebutuhan reservasi, fallback diuji dan tidak ada klaim buatan baru. |
| Quality R-05/R-11/R-15/R-16/R-20/R-21/R-29/R-30/R-31 | **PASS:** grid fotografi menyajikan sumber nyata, bukan bento kartu; sudut kecil konsisten, CTA spesifik, palet tunggal sesuai pilihan pengguna dan konten/font Bulih tetap. Tidak menambah buzzword atau fitur untuk mengisi template. |
| UI Skill Checklist | **PASS untuk revisi:** palet/fokus jelas, komposisi bervariasi, tanpa dekorasi tambahan, media sized, fallback serta breakpoint/keyboard diuji. |
| Code Comment Checklist | **PASS dalam peninjauan komentar:** komentar singkat menjelaskan alasan/batas yang tidak tampak dari kode; tidak menambah banner dekoratif, narasi langkah atau TODO kosong; lisensi/privasi tidak dihapus. |

Gate otomatis design-taste-frontend dijalankan dan menghasilkan **`GATE: OFF (no build active)`**. Ini bukan PASS otomatis. Tidak di-reset, tidak ada waiver baru, dan kit tidak diedit. Audit lama dengan 38 temuan tetap pada [audit UI](bulih-bali-ui-audit.md); hasil manual revisi ini tidak menghapusnya.

## 6. Keputusan, asumsi, dan risiko

- Palet Compass tetap menggantikan palet laut/tema otomatis sebelumnya. Tidak ada tombol atau varian palet gelap.
- Sticky menggantikan komposisi detail bergantian sebelumnya. Grid/spacing mengikuti referensi, sedangkan fallback statis dan breakpoint hamburger 1024px mempertahankan keterbacaan dan keputusan pengguna.
- Pemindahan foto pengantar dan pembagian footer mencegah pengulangan. Semua konten dan foto Gallery yang diminta tetap; tidak menambah newsletter atau kelompok tautan fiktif.
- Beberapa opacity teks referensi terlalu rendah; teks antarmuka menggunakan intensitas yang memenuhi AA dengan warna dasar yang sama. Header tetap solid saat scroll, tanpa menambah blur.
- Hero **736×416px** dan foto bab indeks 13 **555×317px** dapat terlihat kurang tajam ketika diperbesar. Foto tetap bergantung pada host sumber, dengan fallback yang diuji.
- Reservasi tetap dibahas dan dikonfirmasi tim lewat WhatsApp. Tidak ada kalender ketersediaan atau pembayaran otomatis; klaim sumber belum diverifikasi independen.
- Tidak ada perubahan `.env`, konfigurasi kontak, database, data pribadi, pengumpulan data, pembayaran, pengiriman pesan atau deployment. Performa produksi dan audit aksesibilitas menyeluruh di luar skenario tersebut tidak dilakukan.
