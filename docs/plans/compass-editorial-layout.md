# Layout editorial Compass untuk Bulih Bali

Revisi terbaru ada pada [palet, grid dan bab sticky Compass](compass-reference-layout.md). Pengguna memilih palet Compass tetap dan foto sticky; hasil berikut mencatat versi editorial sebelumnya dengan palet laut dan detail bergantian.

## 1. Ringkasan dan tujuan

Revisi 15 Desember 2026 menerapkan komposisi editorial seimbang dari referensi lokal Compass pada website reservasi kunjungan wisata dan edukasi konservasi penyu. Implementasi ini mengikuti permintaan langsung pengguna; tidak menambahkan tahap persetujuan baru.

Homepage mempertahankan tepat lima section dengan ID `hero`, `more`, `visit-details`, `visit-proof`, dan `reserve`. About, Contact, Donation, Gallery, header dan footer mengikuti gaya bersama. Konten Bulih Bali, Instrument Serif 400 normal untuk H1–H4, Sans untuk body/kontrol, palet laut, tema perangkat dan alur reservasi WhatsApp dipertahankan.

Kriteria penerimaan: komposisi foto bervariasi, isi terbaca, CTA mempunyai tujuan nyata, hamburger hanya di bawah 1024px, satu pemilih bahasa dan satu chat, tanpa overflow atau tabrakan hero/chat pada ukuran yang diperiksa. Seluruh 15 foto Gallery tetap ditampilkan sekali.

## 2. Analisis dan desain teknis

Repository memakai Laravel 13, Blade, CSS dan JavaScript biasa. Komponen `bulih-photo`, `reservation-link`, `navigation` dan `bulih-banner` sudah memenuhi kebutuhan; tidak diperlukan dependensi, komponen pembungkus, API atau skema baru. Pemanggil CSS bersama mencakup lima halaman publik serta halaman katalog/inquiry lama.

Entrypoint referensi adalah `reference/2164_compass/2164_compass/index.html`, dengan CSS dan JavaScript di folder yang sama. Source dan screenshot desktop diperiksa. Karakter yang diambil: hero rata kiri bawah, narasi dengan lebar baca terbatas, bab fotografi, susunan foto rapat dengan rasio berbeda, garis tipis, sudut kecil dan footer editorial. Teks perjalanan, foto, font, identitas, newsletter dan halaman timer Compass tidak dipakai.

Pembacaan desain: landing page kunjungan konservasi untuk calon pengunjung, dengan bahasa visual editorial fotografi; **ENERGY 2 / RHYTHM 3 / MOTION 1**. Metode: antislop **during** berdasarkan pilihan sesi, dan ponytail **full**. Pilihan editorial seimbang mempertahankan section dalam aliran dokumen biasa; tidak memakai latar bab sticky, crossfade atau pengambilalihan scroll.

Header homepage fixed di atas foto: solid laut gelap tanpa JavaScript, transparan setelah enhancement di posisi awal, solid kembali ketika scroll melewati 80px. Handler scroll pasif memperbarui satu class. Header halaman lain tetap sticky. Panel native `details` mobile berada di bawah header dan mempunyai batas tinggi serta scroll internal; fokus keluar menutupnya tanpa menarik fokus kembali. Perilaku Escape dan pergantian breakpoint tetap.

Hero minimum 100svh, dengan ruang header di atas dan isi rata bawah. Tingginya boleh bertambah pada ponsel pendek. Narasi perencanaan berlebar maksimum 65ch, diikuti dua foto bertumpuk ringan. Tiga detail disajikan sebagai bab teks/foto bergantian mulai 832px, dengan teks lebih dahulu pada ponsel. Proses reservasi tetap berupa daftar bernomor dengan pemisah tipis.

Dokumentasi foto menggunakan satu portrait dan dua landscape: dua kolom mulai 640px, satu kolom di ponsel. Batas 864px menjaga komposisi rapat. Galeri pendukung mempertahankan kelompok dan urutan foto, dengan gap lebih kecil. Footer memakai token surface/text agar mengikuti kedua tema; band CTA tetap laut gelap. Sudut bersama 4px dan bayangan hijau lebih ringan.

## 3. Perubahan yang diterapkan

| File/bagian | Hasil |
|---|---|
| `resources/views/pages/home.blade.php` | Tiga kartu seragam menjadi bab fotografi; urutan foto homepage akhir `[4, 1, 0, 2, 13, 7, 5, 12]`; lima section, copy dan tujuan CTA tetap. |
| `public/css/penyu.css` | Hero/header Compass, narasi terpusat, bab bergantian, mosaik foto, galeri rapat, sudut/bayangan, footer dan gaya halaman pendukung; responsive, fokus, forced-colors dan reduced motion tetap. |
| `public/js/penyu.js` | Enhancement header homepage dan penutupan menu saat fokus keluar. Fallback foto, bahasa, formulir, Escape dan menu responsif tetap. |
| `tests/Feature/HomepageLayoutTest.php` | Memeriksa tiga judul bab dan delapan indeks foto, selain struktur/reservasi yang sudah diuji. |
| `.tools/reservation-landing/review.cjs` | Ekspektasi header fixed/sticky, foto, kontras header serta asersi transisi scroll, fokus keluar dan header tanpa JavaScript. Artefak diabaikan Git. |
| `.tools/compass-layout/` | Screenshot referensi/aplikasi, runner visual dan laporan pemeriksaan foto akhir. Artefak diabaikan Git. |
| `README.md` dan dua dokumen rencana sebelumnya | Penunjuk revisi terbaru dan hasil verifikasi; hasil lama tetap diberi konteks sebagai riwayat. |

Peninjauan screenshot menemukan foto indeks 2 dan 3 terlalu mirip karena menunjukkan momen rombongan yang sama. Bab terakhir memakai indeks 13, foto dua penyu, untuk memperjelas variasi visual. Delapan sumber foto homepage tidak berulang. Hero lokal dan foto pantai CTA berbeda dari delapan foto tersebut; Gallery tetap menyimpan semua sumbernya, termasuk indeks 3.

Tidak ada copy, section atau kontrol baru untuk mengisi template. Header desktop dan menu mobile menampilkan navigasi yang sama secara saling eksklusif. Navigasi footer tetap diperlukan di akhir halaman; CTA header/menu, hero dan penutup tetap diperlukan pada titik keputusan berbeda. Semua CTA menggunakan komponen dan URL publik bersama. Chat dan pemilih bahasa tetap masing-masing satu. Bagian konten pendukung yang secara eksplisit diminta pengguna tetap, termasuk wording yang berulang pada sumber.

## 4. Tahapan implementasi

1. **Selesai:** inspeksi referensi, komponen, pemanggil dan tes; menetapkan komposisi seimbang sesuai keputusan pengguna.
2. **Selesai:** CSS bersama, hero/header, narasi, bab foto, mosaik dan gaya halaman pendukung tanpa mengganti brand/konten.
3. **Selesai:** perilaku scroll dan fokus menu, dengan fallback native tanpa JavaScript.
4. **Selesai:** tes Laravel, kompilasi Blade, pemeriksaan browser, peninjauan screenshot dan penggantian foto yang terlalu mirip.
5. **Selesai:** dokumentasi hasil serta Delivery Gate dalam cakupan revisi.

## 5. Pengujian dan verifikasi

Sudah dijalankan setelah penggantian foto akhir:

- `.tools/php84/php.exe artisan test --compact`: **45 tes lulus, 1.624 asersi**. Tes memakai data terisolasi, termasuk lima section, CTA/fallback, foto/alt/dimensi, Gallery 15 foto, halaman bilingual dan kompatibilitas fitur lama.
- `.tools/php84/php.exe artisan view:cache`: Blade berhasil dikompilasi.
- `node --check` pada JS aplikasi dan kedua runner: sintaks valid.
- Preview `http://127.0.0.1:8080/en` mengembalikan HTTP 200; server lokal yang sudah ada tetap digunakan.

Runner utama menghasilkan **120 kombinasi lulus**: lima halaman × dua bahasa × dua tema × lebar 320/390/768/1023/1024/1440px. Yang diperiksa: struktur, font seluruh H1–H4, header fixed homepage/sticky halaman lain, jarak heading, dimensi gambar, target kontrol minimum 44px, cursor, kontras teks AA, satu pemilih bahasa, visibilitas menu/desktop dan tanpa overflow. Kontras header transparan dimodelkan terhadap batas foto paling terang setelah overlay 72%.

Sebanyak **40 klik tercatat**: CTA header/menu/hero/penutup dan chat membuka URL WhatsApp yang benar; navigasi dan bahasa menuju halaman yang sesuai; detail hero menuju `#visit-details`; panduan dan Gallery menuju rute dalam bahasa yang aktif. Koneksi keluar untuk tindakan kontak diblokir: **0 pesan dikirim**. Keyboard Enter/Tab/Escape dan skip link, gambar gagal, menu native tanpa JavaScript, forced-colors serta perubahan tema perangkat langsung juga lulus. Error JavaScript/konsol aplikasi **0**; gambar yang sengaja diblokir, error host foto eksternal dan skrip ad-block browser dipisahkan dari error aplikasi.

Asersi tambahan lulus: header transparan di scroll 0, solid pada 81px, kembali transparan pada 0, di desktop dan mobile. Fokus ke tautan bahasa menutup menu tanpa kehilangan fokus, di homepage dan About. Tanpa JavaScript, header tetap solid dan menu/anchor tetap bekerja.

Matriks 120 dijalankan sebelum perubahan terakhir yang hanya mengganti indeks foto 3 menjadi 13. Setelahnya, seluruh 45 tes Laravel dijalankan ulang; runner visual memeriksa delapan kombinasi homepage (EN/ID × terang/gelap × 390/1440px), urutan delapan foto akhir, tanpa overflow dan pemuatan foto pengganti. Runner utama diperbarui agar pengujian berikutnya memakai indeks akhir. Pemeriksaan pemuatan visual diperbaiki dari tunggu tetap 400ms menjadi polling berbatas 10 detik setelah satu run berhenti terlalu dini; hasil akhir dicatat pada `visual-report.json`.

Screenshot seluruh homepage ditinjau pada 1440×900, 390×844 dan 320×568. Screenshot viewport tambahan meninjau hero, bab, mosaik dan footer tema terang, empat halaman pendukung, serta hero Indonesia terang/gelap. Pada ponsel pendek, teks dan aksi tetap berada dalam aliran dokumen; CTA dapat berada di bawah lipatan pertama. Foto bertumpuk tidak menutup teks; bab mobile menempatkan teks lebih dahulu. Artefak berada di `.tools/compass-layout/`; laporan matriks/klik berada di `.tools/reservation-landing/report.json`.

### Delivery Gate antislop

Status berikut berlaku pada **perubahan layout dan perilaku revisi ini**, bukan audit ulang seluruh klaim/konten sumber.

| Item | Status dan bukti |
|---|---|
| R-02 | **PASS untuk copy revisi:** tidak ada copy produk baru; pemindaian menemukan em dash hanya pada konten Bulih lama di About/Donation/band yang secara eksplisit diminta tetap. Tidak diklaim sebagai pembersihan seluruh copy sumber. |
| R-03 | **PASS:** matriks enam lebar tanpa overflow, kontrol 44px, hero/chat terpisah; screenshot desktop/ponsel ditinjau. |
| R-17 | **PASS untuk revisi:** tidak ada angka/statistik produk baru; angka sumber lama tidak disulap menjadi bukti reservasi. |
| R-18 | **PASS untuk revisi:** tidak ada testimoni baru atau testimoni donasi yang dipakai sebagai bukti reservasi. |
| R-23 | **PASS:** arah layout dan aset sudah diotorisasi; hanya foto yang tersedia digunakan, tanpa logo/avatar/aset hasil generasi. |
| R-24 | **PASS:** kelima navigasi dan tautan bahasa diklik menuju rute benar; anchor detail dan rute panduan/Gallery bekerja. |
| R-25 | **PASS dalam sampel browser:** kontras AA kedua tema, termasuk header/hero, diperiksa pada 120 kombinasi; footer terang ditinjau visual. |
| R-26 | **PASS untuk kontrol terdampak:** CTA dan chat membuka tujuan benar, menu/anchor berfungsi; tindakan keluar diblokir tanpa klaim pesan telah dikirim. Form Contact tidak diubah dan tetap membuka draf email. |
| R-27 | **PASS:** fallback gambar gagal tetap menampilkan teks dan aksi; media memesan ruang melalui dimensi/rasio. Tidak ada sumber data asynchronous baru. |
| R-28 | **PASS:** tidak menambahkan FAQ generik. |
| R-32 | **PASS:** keyboard menu, Escape, skip link dan fokus keluar diuji; native details dan outline fokus tetap. |
| R-33 | **PASS:** perubahan langsung pada Blade/CSS/JS source; runner hanya mengamati aplikasi, tidak menambal CSS/source. |
| R-34 | **PASS:** kedua tema perangkat lulus; perubahan tema langsung bekerja, preferensi manual lama diabaikan. |
| R-35 | **PASS dalam cakupan revisi:** app berjalan, Blade dikompilasi, 45 tes dan browser lulus, 40 klik tercatat, error aplikasi 0 dan screenshot ditinjau. Tidak mengklaim seluruh tautan keluar/form lama dikirim ulang. |
| R-36 | **PASS untuk revisi:** tidak ada klaim pelanggan, keamanan atau performa baru; klaim sumber tetap belum diverifikasi independen. |
| R-37 | **PASS:** referensi Compass dan pilihan editorial seimbang dari pengguna menjadi arah; brand, font dan warna tetap. |
| R-38 | **PASS untuk revisi:** foto berasal dari sumber yang sudah tersedia; tidak ada identitas, rating, hasil reservasi atau kegiatan buatan. |
| R-39 | **PASS:** satu H1, heading serif, native link/menu, accessible name/alt, cursor, fokus dan kontrol minimum diperiksa; reduced motion/forced-colors tetap. |
| R-40 | **PASS mekanisme:** dimensi/rasio foto tersedia, hero eager/high priority, foto lain lazy, font lokal swap; tidak ada skrip pihak ketiga baru. Lighthouse/Web Vitals revisi ini tidak diukur. |
| Purpose R-01/R-04/R-06/R-07/R-08/R-09/R-10 | **PASS:** palet laut dan serif tetap karena identitas pengguna, chat relevan untuk kontak; tidak menambah grid latar, badge, panah dekoratif atau blur. Overlay tetap untuk keterbacaan foto hero. |
| Purpose R-12/R-13/R-14/R-19/R-22 | **PASS:** bayangan hijau ringan mengangkat tepi foto sesuai permintaan; bab menggantikan kartu seragam. Transisi header singkat memberi petunjuk keadaan, motion kit lama tetap; tidak menambah glow/ilustrasi dekoratif. |
| Liveliness | **PASS:** ENERGY 2/RHYTHM 3/MOTION 1; headline dan penyu menjadi fokus hero, narasi terpusat lalu foto bertumpuk, bab bergantian, mosaik dan CTA memberi variasi. Serif/ocean menjadi motif bersama, pasir menandai CTA utama. |
| C-1..C-5 | **PASS dalam cakupan revisi:** alasan desain terdokumentasi, kontrol mempunyai tujuan nyata, section berasal dari kebutuhan reservasi, keadaan browser lulus dan tidak ada klaim buatan baru. |
| Quality R-05/R-11/R-15/R-16/R-20/R-21/R-29/R-30/R-31 | **PASS:** ritme mengikuti materi, sudut kecil konsisten, CTA reservasi spesifik, tidak ada copy buzzword baru, identitas Bulih tetap. Tema otomatis mengikuti instruksi pengguna, referensi hanya komposisi dan alasan keputusan dicatat. |

Gate otomatis skill desain dijalankan dan menghasilkan **`GATE: OFF (no build active)`**. Ini bukan PASS otomatis. Gate tidak di-reset, kit tidak diedit, dan audit sebelumnya dengan 38 temuan tetap tercatat di [audit UI](bulih-bali-ui-audit.md). Aturan kit yang bertentangan dengan instruksi pengguna, seperti mengganti kontak nyata dengan `.example`, mengubah palet/font atau memaksakan satu section per layar, tidak dipakai untuk memperluas revisi ini. Tidak ada waiver otomatis baru.

## 6. Keputusan, asumsi, dan risiko

- Komposisi Compass meningkatkan urutan baca tanpa mengubah lima section reservasi; header overlay memberi ruang untuk foto utama, dengan fallback solid untuk keterbacaan tanpa JavaScript.
- Lebar baca terbatas membantu narasi; bab foto memberi fokus per penawaran; mosaik menyajikan dokumentasi rapat tanpa kartu seragam. Sudut kecil dan garis tipis mendukung karakter editorial.
- Instrument Serif, palet laut, hijau tepi foto dan chat berasal dari keputusan pengguna sebelumnya. Footer memakai surface/text untuk tema yang konsisten; pasir tetap aksen keputusan reservasi.
- Tidak ada perubahan `.env`, konfigurasi kontak, data pribadi, pengumpulan data, database, pembayaran, deployment atau pengiriman pesan. Folder referensi tetap.
- Foto hero pilihan pengguna **736×416px** dapat terlihat lembut di desktop karena diperbesar; kode mencatat batas tersebut. Foto Gallery tetap bergantung pada host eksternal dengan fallback yang diuji.
- Status reservasi tetap dibahas dan dikonfirmasi tim lewat WhatsApp, bukan kalender atau pembayaran otomatis. Teks/klaim sumber yang diminta dipertahankan belum diverifikasi secara independen.
- Performa lapangan dan penerbitan tidak diperiksa. Pemeriksaan tidak menyatakan kepatuhan aksesibilitas menyeluruh di luar skenario yang dicatat.
