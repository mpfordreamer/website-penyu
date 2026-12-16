# Perapian tampilan alami Bulih Bali (place)

## 1. Ringkasan dan tujuan

Revisi 15 Desember 2026 merapikan tampilan yang telah memakai Compass: memperjelas foto hero, memperbaiki hierarki judul kecil, merapatkan ritme baca, menyusun Gallery tanpa sel kosong, serta menjaga CTA reservasi terlihat pada layar pertama ponsel pendek. Implementasi langsung telah disetujui pengguna; dokumen ini mencatat perubahan dan verifikasi, bukan permintaan persetujuan tambahan.

Kriteria penerimaan: lima section `hero`, `more`, `visit-details`, `visit-proof`, `reserve` tetap; semua konten Bulih Bali dan 15 foto Gallery dipertahankan; palet Compass dan font Instrument tidak berubah; hamburger hanya di bawah 1024px; satu pemilih bahasa dan satu chat; tidak ada pengulangan foto pada delapan frame utama homepage; CTA dan chat tidak bertumpuk.

## 2. Analisis dan desain teknis

Repository menggunakan Laravel 13, Blade, CSS dan JavaScript biasa. Komponen `bulih-photo`, `reservation-link`, `navigation` dan `bulih-banner` sudah memenuhi kebutuhan. Perubahan menggunakan komponen tersebut tanpa dependensi, API, skema atau abstraksi baru. Referensi tetap `reference/2164_compass/2164_compass/index.html`.

Metode: antislop **during** berdasarkan pilihan sesi, antislop-ui, design-taste-frontend, dan ponytail **full**. Arah tetap **ENERGY 2 / RHYTHM 3 / MOTION 2**: konservasi dan reservasi disampaikan melalui foto nyata, serif editorial, narasi sempit, bab fotografi, grid dokumentasi, dan penutup reservasi. Crossfade hanya menghubungkan foto dengan bab yang sedang dibaca.

Foto hero lama 736×416 dan foto bab ketiga 555×317 terlalu kecil untuk pembesaran desktop. Pengguna mengizinkan penggantian dengan foto beresolusi lebih tinggi dari aset atau sumber yang sudah dipakai. Hero baru berasal dari foto penyu di atas terumbu dengan penyelam, tersedia melalui sumber Wix yang sudah digunakan:

`https://static.wixstatic.com/media/3295b9_24a1c22cf988437da22237c9b8e30484~mv2_d_1920_1280_s_2.jpg`

File publik adalah JPEG **1920×1280**, kualitas 85, **488.632 byte**. Tidak ada gambar generasi atau peningkatan resolusi buatan. Fallback AVIF 980×653 tetap. Bab ketiga memakai foto pantai indeks 0 yang sudah tersedia, **1200×800**, sedangkan foto kecil indeks 13 dipindahkan ke grid dokumentasi yang lebih kecil.

Overlay hero menjadi slate 64%, dari 72%, agar detail foto terlihat sambil mempertahankan kontras putih. Rasio konservatif terhadap foto putih adalah **5,38:1**. Crop mobile `30% 50%` menjaga subjek penyu. Palet tetap glacier `#F7F9FC`, slate `#0F172A`, cobalt `#0047AB`, putih dan warna sekunder Compass; kedua preferensi tema perangkat memakai tampilan terang yang sama.

## 3. Perubahan yang diterapkan

| File/bagian | Perubahan dan alasan |
|---|---|
| `public/images/bulih-hero-high-res.jpg` | Hero lokal lebih tajam; ukuran file dibatasi di bawah 500.000 byte. |
| `config/bulih.php` | Path hero dan alt EN/ID sesuai isi foto; fallback tetap tersedia. |
| `public/css/penyu.css` | Spasi editorial 64–96px, overlay 64%, crop mobile, ruang chat/safe-area, hero ponsel pendek, hierarki langkah/footer, gap pengantar, dan Gallery terisi penuh. |
| `resources/views/pages/home.blade.php` | Foto bab `[4, 2, 0]`, dokumentasi `[7, 1, 13, 5, 12]`; delapan sumber berbeda. |
| `resources/views/pages/gallery.blade.php` | Urutan foto disusun ulang tanpa menghapus sumber, alt, dimensi atau tautan. |
| `resources/views/layouts/app.blade.php` | OG image memakai hero baru; label kredit dibungkus dan koma pemisah dihapus agar wrapping alami. |
| `tests/Feature/HomepageLayoutTest.php`, `BulihContentTest.php` | Ekspektasi urutan foto dan pemeriksaan dimensi/bobot hero disesuaikan. |
| Runner yang sudah tersedia di `.tools/` | Asersi CTA pada viewport pertama, jumlah sel grid, serta foto/fokus sticky diperbarui. Folder tetap diabaikan Git. |
| README dan dokumen revisi sebelumnya | Status terbaru dan penunjuk riwayat diperbarui. |

Judul proses 24–32px, judul langkah 18px, dan judul footer 20px mempertahankan Instrument Serif 400 normal dengan tingkat kepentingan yang lebih jelas. Spasi footer 40–64px mengurangi ruang berlebih. Crop foto kegiatan indeks 4 ditempatkan pada bab pertama dengan `50% 35%`.

Pada lebar di bawah 640px dengan tinggi maksimal 700px, hero memakai padding atas 96px, H1 36px, pengantar 16px dan gap aksi 12px. Ruang bawah 88px ditambah safe-area mencegah chat menutup CTA. Aturan lama yang menyempitkan teks/aksi untuk menyisakan kolom chat dihapus.

Gallery memakai urutan `[14, 0, 13, 1, 2, 4, 6, 7, 8, 11, 3, 5, 10, 9, 12]`. Grid tetap tiga kolom di atas 1024px dan dua kolom di bawahnya, dengan gap 6px dan urutan DOM yang sama dengan urutan visual. Foto penutup indeks 12 membentang dua kolom dan dua baris pada tablet/ponsel. Hasilnya tujuh baris desktop dan dua belas baris tablet/ponsel tanpa sel kosong; tidak memakai dense flow.

Pemeriksaan redundansi: delapan frame utama homepage tidak mengulang sumber. Foto hero juga ada di Gallery karena pengguna meminta seluruh Gallery tetap; penggunaan lintas halaman ini diperlukan. Header/menu mobile saling eksklusif, sementara navigasi footer membantu pengunjung di akhir halaman. CTA pada header, hero dan penutup memakai komponen/tujuan bersama karena tersedia pada tahap baca berbeda. Tidak ada pemilih bahasa, chat, section penutup atau komponen logika baru yang digandakan. Konten sumber yang secara eksplisit diminta tetap dipertahankan.

## 4. Tahapan implementasi

1. **Selesai:** inspeksi foto, layout, komponen, pemanggil, tes dan pilihan pengguna.
2. **Selesai:** penggantian hero serta foto bab, urutan Gallery, metadata dan alt.
3. **Selesai:** perapian spasi, hierarki judul, hero ponsel pendek, grid dan kredit footer.
4. **Selesai:** tes Laravel, kompilasi Blade, matriks browser, pemeriksaan sticky serta klik tujuan.
5. **Selesai:** peninjauan screenshot desktop/ponsel dan Delivery Gate; catatan pemuatan foto jarak jauh dijelaskan di bawah.

## 5. Pengujian dan verifikasi

Sudah dijalankan untuk revisi ini:

- `.tools/php84/php.exe artisan test --compact`: **45 tes lulus, 1.650 asersi**. Pemeriksaan hero mencakup 1920×1280 dan batas 500.000 byte; struktur, CTA, Gallery dan fitur lama tetap lulus.
- `.tools/php84/php.exe artisan view:cache`: Blade berhasil dikompilasi.
- Pemeriksaan native `System.Drawing` mengonfirmasi dimensi dan bobot hero.
- `node .tools/reservation-landing/review.cjs`: **160 kombinasi lulus**, lima halaman × EN/ID × preferensi terang/gelap × lebar 320/390/680/768/1023/1024/1025/1440px. Palet, font, navigasi, kontras AA, dimensi, grid penuh, footer dan tanpa overflow diperiksa. CTA reservasi berada pada viewport pertama seluruh kasus homepage, termasuk 320×568.
- Runner utama mencatat **40 klik**, **0 error aplikasi**, **0 pesan terkirim**; navigasi, bahasa, CTA, anchor, menu, keyboard/Escape, gambar gagal, tanpa JavaScript, forced-colors dan perubahan tema langsung lulus.
- `node .tools/compass-layout/verify-visual.cjs`: **delapan pemeriksaan foto**, bab sticky maju/mundur, fokus ditahan/dilepas, resize dengan fokus dipertahankan, reduced motion, viewport pendek, breakpoint 1024/1025, mask AA, tanpa IntersectionObserver/JavaScript, dan gambar aktif gagal lulus.
- Runner sticky mencatat **enam klik sumber foto** yang membuka tujuan benar serta **14 screenshot viewport**. Total dua runner: **46 klik**, tanpa pengiriman pesan.
- Screenshot hero 1440×900, ID 390×844, ID 320×568 dengan preferensi gelap, bab sticky, grid dokumentasi, footer serta empat halaman pendukung ditinjau. Screenshot homepage penuh dibuat melalui helper `shoot.mjs`; foto sumber tertentu memerlukan waktu tunggu tambahan.

Screenshot homepage ID 390px dan ID 320×568 diulang dengan `--wait 5000` setelah laporan foto lambat; hasil ulang tidak memberi peringatan dan seluruh frame ditinjau dengan foto utuh. Screenshot Gallery ID 390px juga berhasil tanpa peringatan: seluruh 15 foto, gambar penutup selebar grid, banner dan footer ditinjau. Pengulangan ini memperbaiki artefak peninjauan, tanpa perubahan source produk atau klaim performa baru.

Laporan browser tersimpan di `.tools/reservation-landing/report.json` dan `.tools/compass-layout/visual-report.json`. Artefak screenshot berada di `.tools/compass-layout/natural-*` dan file viewport runner. Artefak ini diabaikan Git, bukan aset tambahan pada produk. Preview Laravel tetap tersedia di `http://127.0.0.1:8080`.

### Delivery Gate antislop

Hasil manual berikut berlaku untuk cakupan perapian ini. Konten sumber lama yang diminta pengguna tidak diklaim telah diaudit atau diverifikasi secara independen.

| Item | Status dan bukti |
|---|---|
| R-02 | **PASS dalam revisi:** tidak menambah em dash; tanda baca pada konten sumber yang diminta tetap. |
| R-03 | **PASS:** 160 kombinasi tanpa overflow; CTA pertama dan chat terpisah pada 320×568. |
| R-17 | **PASS dalam revisi:** tidak menambah angka pemasaran atau statistik. |
| R-18 | **PASS dalam revisi:** tidak menambah testimoni atau identitas buatan. |
| R-23 | **PASS:** pengguna mengizinkan penggantian foto dari aset/sumber yang sudah digunakan; tidak membuat logo atau gambar generasi. |
| R-24 | **PASS untuk kontrol terdampak:** navigasi, anchor, bahasa dan sumber foto mencapai tujuan benar melalui klik. |
| R-25 | **PASS dalam pemeriksaan:** matriks kontras AA, overlay hero 5,38:1 dan mask sticky diperiksa. |
| R-26 | **PASS untuk kontrol terdampak:** 46 klik benar; reservasi memakai WhatsApp yang sama dan menu bekerja. |
| R-27 | **PASS:** fallback gambar mempertahankan teks, dimensi dan tindakan; gambar aktif gagal diuji. |
| R-28 | **PASS:** tidak menambah FAQ atau section pengisi. |
| R-32 | **PASS:** keyboard/Escape/skip link, fokus menu serta fokus foto setelah resize diuji. |
| R-33 | **PASS:** perubahan produk langsung pada source Blade/CSS/config; runner hanya memeriksa browser. |
| R-34 | **PASS:** palet terang tetap pada kedua preferensi perangkat, tanpa tombol tema. |
| R-35 | **PASS dalam revisi:** app berjalan, tes dan kompilasi berhasil, 46 klik tercatat, screenshot ditinjau. |
| R-36 | **PASS dalam revisi:** tidak membuat klaim pelanggan, keamanan atau performa; metrik yang disebut benar-benar diperiksa. |
| R-37 | **PASS:** Compass, serif, lima section dan pilihan foto berasal dari arah pengguna; ENERGY 2/RHYTHM 3/MOTION 2 tetap. |
| R-38 | **PASS dalam revisi:** foto nyata dan copy yang sudah disetujui; tidak menambah produk, tim atau fakta buatan. |
| R-39 | **PASS untuk komponen terdampak:** nama kontrol, alt, dimensi, heading, fokus, kontrol native dan reduced motion diperiksa. |
| R-40 | **PASS mekanisme:** hero lokal eager/high priority, dimensi tetap, foto lain lazy, tanpa skrip pihak ketiga baru; performa produksi tidak diukur. |
| R-01 | **PASS:** warna Compass dipilih pengguna; overlay memiliki tujuan kontras yang terukur. |
| R-04 | **PASS:** ikon chat menunjukkan fungsi kontak, tidak menambah ikon dekoratif. |
| R-06 | **PASS:** Instrument Serif mempertahankan karakter editorial; Sans tetap untuk isi/kontrol. |
| R-07 | **PASS:** tidak menambah pola grid dekoratif. |
| R-08 | **PASS:** tidak menambah panah dekoratif pada CTA. |
| R-09 | **PASS:** tidak menambah pill badge; label kampanye sumber tetap. |
| R-10 | **PASS:** tidak menambah blur atau glassmorphism. |
| R-12 | **PASS:** frame pendukung memakai bayangan ringan untuk pemisahan; grid/stage tetap datar. |
| R-13 | **PASS:** tidak menambah glow pada kontrol atau elemen lain. |
| R-14 | **PASS:** foto mengikuti rasio/isi, bukan kartu fitur seragam. |
| R-19 | **PASS:** tidak menambah animasi; pergantian foto yang sudah ada mengikuti bab dan beralih statis pada reduced motion. |
| R-22 | **PASS:** tidak menambah ilustrasi generik. |
| Liveliness: dials | **PASS:** ENERGY 2/RHYTHM 3/MOTION 2 tertulis dan sesuai komposisi. |
| Liveliness: fokus | **PASS:** hero/CTA, judul narasi, foto bab, dokumentasi dan penutup memiliki fokus jelas pada screenshot. |
| Liveliness: whitespace | **PASS:** gap editorial, heading dan footer membentuk kelompok baca, bukan ruang sisa. |
| Liveliness: aksen | **PASS:** cobalt menandai reservasi dan tautan; foto membawa variasi warna alami. |
| Liveliness: motif | **PASS:** serif editorial dan fotografi konservasi menyatukan halaman. |
| Liveliness: arah | **PASS:** arah Compass dan pilihan gambar telah ditetapkan sebelum implementasi. |
| C-1 | **PASS:** alasan overlay, crop, spasi, hierarki dan grid tertulis di dokumen ini. |
| C-2 | **PASS untuk revisi:** kontrol terdampak memiliki tujuan/aksi yang dibuktikan melalui klik. |
| C-3 | **PASS:** lima section yang diminta pengguna tetap; tidak ada section tambahan. |
| C-4 | **PASS dalam pemeriksaan:** breakpoint, tema perangkat, keyboard, reduced motion dan fallback diuji. |
| C-5 | **PASS dalam revisi:** tidak menambah klaim atau bukti pelanggan buatan; sumber lama tetap memiliki batas verifikasi. |
| R-05/R-11 | **PASS:** komposisi editorial, bab dan grid foto berbeda; radius tetap konsisten, tanpa pill atau kartu tambahan. |
| R-15/R-16 | **PASS dalam revisi:** CTA reservasi spesifik tetap; tidak menambah buzzword. |
| R-20/R-30 | **PASS:** referensi dipakai sesuai permintaan untuk layout, dengan foto, font dan konten konservasi Bulih Bali. |
| R-21/R-29 | **PASS:** tema terang tetap dan palet Compass merupakan pilihan eksplisit pengguna. |
| R-31 | **PASS:** semua keputusan utama memiliki alasan di bagian desain/perubahan. |
| UI Skill Checklist | **PASS dalam revisi:** hierarki, palet, variasi foto, kontrol, fallback, media sized dan responsivitas diperiksa; aturan dashboard tidak relevan. |

Gate otomatis design-taste-frontend dijalankan sekali dan menghasilkan **`GATE: OFF (no build active)`**. Hasil ini bukan PASS otomatis dan tidak diulang atau di-reset. Tidak ada waiver baru. Audit lama dengan temuan terbuka tetap pada [audit UI](bulih-bali-ui-audit.md); perapian ini tidak menghapus hasil audit tersebut.

## 6. Keputusan, asumsi, dan risiko

Font, seluruh konten sumber, struktur lima section, alur reservasi, dan sticky desktop dipertahankan. Tidak ada perubahan JavaScript produk, `.env`, database, pembayaran, pengiriman pesan nyata atau deployment. Preview server tetap berjalan untuk peninjauan lokal.

Hero dan foto bab ketiga sudah lebih besar, tetapi beberapa foto sumber lain tetap beresolusi kecil; urutan/frame mengurangi pembesaran yang tidak perlu. Foto Gallery indeks 14 dan hero berbagi subjek secara sengaja. Foto jarak jauh tetap bergantung pada kecepatan/ketersediaan host sumber; helper screenshot sempat melaporkan beberapa foto belum selesai setelah tiga detik. Fallback diuji, tetapi tes layout tidak menjamin semua host selalu cepat.

Hak publikasi foto, klaim dan testimoni sumber lama, akun WhatsApp, pengiriman email nyata serta performa produksi belum diverifikasi secara independen. Tidak ada klaim LCP/INP/CLS baru. Formulir Contact dan inquiry lama tidak dikirim ulang pada pemeriksaan visual ini; tes backend yang relevan tetap lulus.
