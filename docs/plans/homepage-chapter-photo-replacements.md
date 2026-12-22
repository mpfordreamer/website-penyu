# Penggantian foto Turtle Conservation dan Visit Planning

Implementasi dan verifikasi, 22 Desember 2026. **Delivery Gate antislop: PASS** untuk perubahan foto dan komponen terkait.

## 1. Ringkasan dan tujuan

Foto pertama pengguna dipasang pada Turtle Conservation dan foto kedua pada Visit Planning, untuk homepage Inggris dan Indonesia. Marine Education tetap memakai gambar yang tersedia; urutan serta jumlah foto galeri dipertahankan.

Kedua pemetaan selesai. Foto kedua disimpan sebagai public/images/visit-planning.png, dengan dimensi asli **738 × 375** dan ukuran **421.918 byte**. File merupakan salinan PNG asli lampiran pengguna, tanpa konversi, crop permanen, atau peningkatan resolusi.

## 2. Analisis dan desain teknis

Foto pertama cocok dengan galeri indeks 0, yaitu 1000549705.jpg, dan digunakan kembali pada bab pertama. Marine Education memakai indeks 2. Visit Planning menggunakan aset PNG lokal.

Komponen foto menerima prop opsional photo dengan struktur url, alt, width, dan height. Pemanggil tanpa prop tersebut mempertahankan pemetaan galeri. Foto khusus tidak diberi data-photo-index karena tidak berasal dari galeri. Struktur figure, tautan asli, fallback, lazy loading, dan dimensi intrinsik tetap digunakan.

Arah visual mengikuti Compass, **ENERGY 2 / RHYTHM 2 / MOTION 1**. Font, warna, susunan bab, dan perilaku sticky tidak diubah. Foto pertama digunakan kembali untuk menghindari salinan aset yang tidak diperlukan. Pengulangannya pada bab dan galeri mempertahankan konten yang tersedia. PNG dipertahankan untuk menjaga byte asli foto kedua.

## 3. Perubahan yang diterapkan

| Komponen | Perubahan |
| --- | --- |
| resources/views/pages/home.blade.php | Turtle Conservation memakai indeks 0; Visit Planning menerima data foto lokal |
| resources/views/components/bulih-photo.blade.php | Mendukung prop foto opsional, markup galeri dan fallback yang tersedia |
| config/bulih.php | Path, dimensi, dan alt Inggris/Indonesia untuk Visit Planning |
| public/images/visit-planning.jpeg | Foto kedua asli pengguna |
| Tes homepage dan konten Bulih Bali | Pemetaan, metadata, fallback markup, dan kompatibilitas galeri |

Alt foto kedua: Inggris, “Sea turtle swimming underwater in blue water.” Indonesia, “Penyu berenang di bawah air berwarna biru.” Tidak ada perubahan API backend, database, dependensi, CSS, atau JavaScript produksi.

## 4. Tahapan implementasi

1. Konfirmasi kecocokan foto pertama dengan galeri indeks 0.
2. Ambil foto kedua asli dari lampiran percakapan, salin ke aset publik, dan bandingkan hash.
3. Perluas komponen foto dan terapkan pemetaan kedua bahasa.
4. Jalankan tes, pemeriksaan browser, tinjauan screenshot, dan Delivery Gate.

Seluruh tahapan selesai. SHA-256 aset sama dengan lampiran asli: E2D73E679CA20302BCBC22E89A84F5AC90367901131EFAD0166DC6994FCC3744.

## 5. Tes dan verifikasi

Hasil yang telah dijalankan:

- Tes homepage/konten: **22 tes, 1.896 asersi, lulus**.
- Seluruh suite Laravel: **84 tes, 3.169 asersi, lulus**.
- Sintaks config/bulih.php dan git diff --check lulus.
- Browser Chrome terisolasi: delapan kombinasi bahasa/lebar 320, 390, 768, dan 1440 px; dua pemeriksaan desktop reduced-motion tambahan.
- Runner browser mencatat **9 klik, 11 screenshot, dan nol error JavaScript/console yang tidak diharapkan**. Dua pemeriksaan browser tambahan membuka foto pertama; satu pemeriksaan Enter membuka foto kedua.
- Tidak ada overflow horizontal. PNG terdecode pada dimensi 738 × 375. Tiga foto bab dan 13 foto galeri tetap tersedia.
- Desktop menggunakan sticky stage; reduced motion serta JavaScript nonaktif menggunakan susunan statis.
- Pemblokiran PNG yang disengaja menampilkan fallback yang tersedia. Kegagalan jaringan pada skenario ini memang bagian dari tes.
- Screenshot desktop, ponsel, Turtle Conservation, dan fallback ditinjau.
- Image Docker lokal berhasil dibangun ulang dan layanan app/scheduler diperbarui. Homepage /en dan /id serta PNG baru mengembalikan HTTP 200 pada port 8080; hash PNG yang dilayani sama dengan aset asli. Container app dan database sehat.

Kontras teks dihitung dari aturan CSS yang dipertahankan: slate terhadap latar halaman sekitar **16,93:1**. Batas konservatif overlay putih 55% terhadap foto hitam memberi sekitar **5,31:1** pada area teks desktop. Ini merupakan perhitungan CSS, bukan pengukuran Lighthouse atau Web Vitals.

| Elemen/skenario | Bukti |
| --- | --- |
| Turtle Conservation | Foto galeri 0 pada kedua bahasa; klik menuju gambar asli |
| Marine Education | Sumber galeri 2 tetap tersedia |
| Visit Planning | PNG lokal, src dan href sama, dimensi dan alt sesuai |
| Klik foto kedua | Membuka /images/visit-planning.png |
| Enter pada tautan foto kedua | Membuka PNG lokal melalui keyboard |
| Sticky desktop | Foto ketiga aktif ketika bab Visit Planning terlihat |
| Reduced motion | Foto berada dalam susunan bab statis |
| PNG gagal dimuat | Fallback terlihat dan ruang frame tetap disediakan |
| JavaScript nonaktif | Foto serta tautannya berfungsi |

Artefak lokal: .tools/article-actions/chapter-photo-report.json dan screenshot chapter-*.png. Tes dan artefak mengikuti aturan Git yang sudah mengabaikannya. Pengujian menggunakan server localhost dengan database :memory:.

### Delivery Gate: Hard Gate

| Aturan | Status dan bukti |
| --- | --- |
| R-02 | PASS: alt dan dokumen baru bebas em dash |
| R-03 | PASS: empat lebar, tidak ada overflow, area sentuh tautan foto besar |
| R-17 | PASS: tidak ada statistik produk baru; angka verifikasi berasal dari tes |
| R-18 | PASS: tidak ada testimonial atau identitas fiktif baru |
| R-23 | PASS: kedua foto dipilih pengguna; PNG asli disalin dan hash diverifikasi |
| R-24 | PASS: tautan foto menuju sumber yang tersedia |
| R-25 | PASS: teks/overlay memenuhi AA; perhitungan konservatif dicatat |
| R-26 | PASS: tautan kedua foto benar-benar dibuka |
| R-27 | PASS: ruang gambar disediakan, fallback error diuji, keadaan halaman dipertahankan |
| R-28 | PASS: tidak ada FAQ |
| R-32 | PASS: anchor native, alt/nama tautan, gaya fokus, dan aktivasi Enter |
| R-33 | PASS: source ditulis langsung, tanpa skrip penggantian source/CSS |
| R-34 | PASS: kebijakan tema tetap; markup foto tidak bergantung tema |
| R-35 | PASS: aplikasi dijalankan, klik/Enter dicatat, screenshot ditinjau, nol error aplikasi |
| R-36 | PASS: tidak ada klaim keamanan, performa, atau kepatuhan baru |
| R-37 | PASS: arah Compass dan dials dari rencana yang disetujui |
| R-38 | PASS: gambar asli pengguna, tanpa konten produk yang dibuat |
| R-39 | PASS: native anchor, alt bilingual, dimensi, fallback, pointer/fokus |
| R-40 | PASS: dimensi PNG dan lazy loading di bawah hero; tanpa script pihak ketiga baru |

### Delivery Gate: Purpose-Gate

| Aturan | Status dan bukti |
| --- | --- |
| R-01 | PASS: palet UI dipertahankan |
| R-04 | PASS: foto berkaitan dengan bab yang dipilih pengguna |
| R-06 | PASS: tipografi Instrument dipertahankan |
| R-07 | PASS: tidak ada pola latar baru |
| R-08 | PASS: tidak ada panah dekoratif |
| R-09 | PASS: tidak ada badge |
| R-10 | PASS: tidak ada glassmorphism |
| R-12 | PASS: bayangan frame yang tersedia dipertahankan |
| R-13 | PASS: tidak ada glow |
| R-14 | PASS: susunan bab dipertahankan, tanpa kartu tambahan |
| R-19 | PASS: tidak menambah animasi; sticky/reduced motion diuji |
| R-22 | PASS: foto asli, tanpa ilustrasi generatif |

### Delivery Gate: Liveliness

| Pemeriksaan | Status dan bukti |
| --- | --- |
| Dials eksplisit | PASS: ENERGY 2 / RHYTHM 2 / MOTION 1 |
| Sesuai dials | PASS: komposisi editorial dan gerak yang tersedia |
| Fokus layar | PASS: judul bab dan foto menonjol, screenshot ditinjau |
| Ruang struktural | PASS: jarak bab/frame dipertahankan |
| Aksen disengaja | PASS: cobalt UI dipertahankan |
| Identitas | PASS: tipografi, palet, dan komposisi Bulih Bali |
| Design Read | PASS: arah dinyatakan dalam rencana sebelum implementasi |

### Delivery Gate: Craftsmanship dan Quality Locks

| Pemeriksaan | Status dan bukti |
| --- | --- |
| C-1 | PASS: penggunaan komponen, sumber foto, dan format asli mempunyai alasan |
| C-2 | PASS: tautan, fallback, sticky, dan tanpa JavaScript diuji |
| C-3 | PASS: hanya pemetaan foto yang diminta |
| C-4 | PASS: empat lebar, dua bahasa, reduced motion, error, tanpa JavaScript |
| C-5 | PASS: sumber gambar asli dan hasil tes dapat ditelusuri |
| R-05 | PASS: susunan halaman berbasis konten dipertahankan |
| R-11 | PASS: radius frame yang tersedia |
| R-15 | PASS: tidak ada CTA baru |
| R-16 | PASS: tidak ada buzzword baru |
| R-20 | PASS: identitas Bulih Bali dan screenshot yang ditinjau |
| R-21 | PASS: kebijakan tema tidak diubah |
| R-29 | PASS: palet UI tidak bertambah |
| R-30 | PASS: tidak meniru produk lain |
| R-31 | PASS: alasan pemetaan, komponen, dan format PNG dicatat |

Supplement antislop-ui lulus untuk cakupan ini. Tidak ada komentar produksi baru yang memerlukan pembersihan antislop-code.

## 6. Keputusan, asumsi, dan risiko

- Foto pertama digunakan kembali dari galeri; foto kedua memakai PNG asli pengguna.
- Pemanggil tanpa prop photo mempertahankan perilaku sebelumnya.
- Foto 738 × 375 diperbesar oleh tampilan sticky desktop; resolusi asli tetap dipertahankan.
- Skema, artikel database, kredensial, dan konfigurasi environment tidak diubah.
- Docker lokal telah diperbarui dan diverifikasi pada http://127.0.0.1:8080. Deployment ke VPS belum dilakukan.
