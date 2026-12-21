# Verifikasi tombol visibilitas password admin

22 Desember 2026. **Delivery Gate antislop: PASS**, untuk kontrol password login yang diubah.

Tombol mata berada di kanan input password. Klik, Enter, dan Space menampilkan atau menyembunyikan password tanpa mengubah nilainya atau mengirim formulir. Nama aksesibel berubah antara **Tampilkan password** dan **Sembunyikan password**; garis pada ikon menunjukkan tindakan menyembunyikan. Password tetap tersembunyi saat halaman dimuat atau dipulihkan melalui `pageshow`. Tanpa JavaScript, tombol tidak ditampilkan dan input password native tetap tersedia.

Perubahan menggunakan view login, CSS admin, dan JavaScript admin yang tersedia. Tidak ada dependensi, perubahan autentikasi, penyimpanan password, logging password, atau perubahan database.

Arah desain mengikuti admin Bulih Bali yang ada: Instrument, palet Compass, **ENERGY 2 / RHYTHM 2 / MOTION 1**. Ikon mata diminta pengguna; ukuran 44 px memudahkan sentuhan, padding kanan 56 px memisahkan teks dari ikon, dan garis ikon membedakan tindakan berikutnya. Tidak ada animasi baru.

## Bukti pemeriksaan

- Seluruh suite Laravel: **82 tes, 3.121 asersi, lulus**.
- Tes admin terfokus: **10 tes, 172 asersi, lulus**.
- Semua tes JavaScript lulus, termasuk visibilitas password, menu artikel, analitik, dan sembilan kasus section reveal.
- Sintaks JavaScript dan `git diff --check` lulus.
- Browser Chrome terisolasi: **10 klik, empat viewport, delapan screenshot, nol error console/JavaScript**.
- Lebar 320, 390, 768, dan 1440 px: tidak ada overflow; tombol berada di dalam input, berukuran 44 × 44 px; padding kanan 56 px menjaga teks dari ikon.
- Tab mencapai tombol mata; Enter/Space mengganti visibilitas; fokus memiliki outline 3 px; tombol tetap `type="button"` dan tidak mengirim login.
- Ikon diperiksa melalui atribut SVG `hidden` dan computed display, lalu screenshot ditinjau. Keadaan mata biasa dan mata bergaris tampil berbeda.
- Reload tetap masked; JavaScript nonaktif mempertahankan `type="password"` dan `autocomplete="current-password"`.
- Tes PHP memastikan password tidak diisi ulang setelah login gagal. Validasi, hashing, CSRF, pembatasan login, dan autentikasi tetap lulus.

| Elemen | Bukti klik/keyboard |
| --- | --- |
| Mata pada password tersembunyi | Klik/Enter membuka teks, nama menjadi Sembunyikan password, garis ikon tampil |
| Mata bergaris pada password terlihat | Klik/Space menyembunyikan teks, nama kembali Tampilkan password, garis hilang |
| Nilai input | Tetap sama setelah kedua tindakan, termasuk karakter khusus pada tes JavaScript |
| Tab dari input | Mencapai mata, fokus terlihat; Tab berikutnya mencapai tombol submit |
| Masuk admin dengan input kosong | Validasi required bekerja; tidak ada navigasi atau status penyimpanan palsu |
| Tanpa JavaScript | Mata tersembunyi, input native dan autocomplete tetap tersedia |

Pengujian menggunakan server localhost dan database `:memory:`. Teks password pada screenshot adalah data sintetis, bukan kredensial pengguna. Artefak tersedia secara lokal di `.tools/article-actions/password-browser-report.json` dan `password-*.png`. Folder tes dan artefak tetap mengikuti aturan Git yang sudah ada.

## Delivery Gate

### Hard Gate

| Aturan | Status dan bukti |
| --- | --- |
| R-02 | PASS: teks baru tidak memakai em dash |
| R-03 | PASS: empat viewport, tidak ada overflow, target 44 px |
| R-17 | PASS: tidak ada statistik produk; angka tes berasal dari eksekusi |
| R-18 | PASS: tidak ada testimonial baru |
| R-23 | PASS: ikon mata diminta pengguna; tidak ada aset tambahan |
| R-24 | PASS: tidak menambah navigasi atau tujuan tautan |
| R-25 | PASS: ikon memakai slate `#0F172A` di atas putih, rasio sekitar 17,85:1; fokus memakai cobalt |
| R-26 | PASS: tombol mouse/keyboard benar-benar mengganti tipe input dan ikon |
| R-27 | PASS: input kosong, validasi, dan error login diuji; status pemeriksaan login yang ada dipertahankan |
| R-28 | PASS: tidak ada FAQ |
| R-32 | PASS: Tab, Enter, Space, dan outline 3 px diuji |
| R-33 | PASS: perubahan ditulis langsung pada sumber asli |
| R-34 | PASS: preferensi perangkat gelap tidak merusak tema terang admin yang ada |
| R-35 | PASS: localhost dijalankan; sepuluh klik dan screenshot dicatat; nol error |
| R-36 | PASS: tidak ada klaim keamanan atau performa baru |
| R-37 | PASS: arah mengikuti admin Compass yang tersedia |
| R-38 | PASS: tidak membuat konten produk; data browser jelas sintetis dan terisolasi |
| R-39 | PASS: button native, nama dinamis, aria-controls, ikon aria-hidden, pointer, hover/active/fokus |
| R-40 | PASS: SVG memiliki dimensi; tidak ada script atau media pihak ketiga baru |

### Purpose-Gate

| Aturan | Status dan bukti |
| --- | --- |
| R-01 | PASS: palet yang ada digunakan, tanpa gradien baru |
| R-04 | PASS: ikon mata berkaitan langsung dengan visibilitas password |
| R-06 | PASS: tipografi Instrument dipertahankan |
| R-07 | PASS: tidak ada pola latar |
| R-08 | PASS: tidak ada panah dekoratif |
| R-09 | PASS: tidak ada badge |
| R-10 | PASS: tidak ada glassmorphism |
| R-12 | PASS: tidak ada bayangan elevasi baru; inset menandai tombol ditekan |
| R-13 | PASS: tidak ada glow |
| R-14 | PASS: tidak ada kartu fitur |
| R-19 | PASS: tidak ada animasi baru, sesuai MOTION 1 |
| R-22 | PASS: tidak ada ilustrasi baru |

### Liveliness

| Pemeriksaan | Status dan bukti |
| --- | --- |
| Dials eksplisit | PASS: ENERGY 2 / RHYTHM 2 / MOTION 1 |
| Sesuai dials | PASS: perubahan ringan di formulir yang sudah ada |
| Fokus utama | PASS: judul dan tombol Masuk admin tetap menonjol |
| Ruang struktural | PASS: label terpisah jelas, ruang teks dan ikon tidak bertabrakan |
| Aksen disengaja | PASS: cobalt tetap untuk submit dan fokus |
| Identitas | PASS: tipografi dan palet Bulih Bali dipertahankan |
| Design Read | PASS: arah admin yang tersedia diumumkan sebelum perubahan |

### Craftsmanship dan Quality Locks

| Pemeriksaan | Status dan bukti |
| --- | --- |
| C-1 | PASS: posisi, ukuran, padding, dan ikon memiliki alasan tertulis |
| C-2 | PASS: tombol bekerja; tanpa JavaScript kontrol tidak ditampilkan |
| C-3 | PASS: hanya kontrol yang diminta ditambahkan |
| C-4 | PASS: keyboard, empat viewport, reload, nilai input, dan JavaScript nonaktif diuji |
| C-5 | PASS: hasil verifikasi nyata; data browser sintetis dijelaskan |
| R-05 | PASS: susunan formulir login dipertahankan |
| R-11 | PASS: radius memakai token yang ada |
| R-15 | PASS: nama kontrol menyatakan tindakan visibilitas password |
| R-16 | PASS: tidak ada buzzword |
| R-20 | PASS: identitas admin tetap sama, screenshot ditinjau |
| R-21 | PASS: kebijakan tema tidak diubah oleh fitur password |
| R-29 | PASS: tidak ada warna baru |
| R-30 | PASS: tidak meniru produk lain |
| R-31 | PASS: alasan visual dan interaksi dicatat |

Supplement antislop-ui lulus untuk kontrol ini. Tidak ada komentar produksi yang ditambah atau diubah, sehingga antislop-code tidak membutuhkan pembersihan komentar.

Belum diterapkan ke VPS; Firefox dan Safari belum diuji. Tidak ada pengukuran Lighthouse atau Web Vitals produksi.
