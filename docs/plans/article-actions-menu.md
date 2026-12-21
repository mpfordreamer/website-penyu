# Menu tiga titik untuk aksi artikel

Dokumen implementasi dan verifikasi, 22 Desember 2026.

## 1. Ringkasan dan tujuan

Tiga tautan pada setiap artikel aktif diganti dengan menu tiga titik vertikal di kanan judul. Menu hanya menampilkan **Edit** dan **Delete**. Edit membuka editor Inggris; tab Indonesia tetap tersedia. Delete membuka konfirmasi pemindahan ke Sampah.

Kriteria penerimaan telah diperiksa: menu native, satu menu terbuka, penggunaan mouse dan keyboard, target sentuh minimal 44 px, tampilan ponsel, serta preservasi alur konfirmasi dan pemulihan.

## 2. Analisis dan desain teknis

Daftar sebelumnya mengulang dua tautan edit bahasa, sedangkan editor sudah memiliki tab Inggris/Indonesia. Penggabungan mempertahankan akses kedua bahasa dan mengurangi pengulangan kontrol. Tab bahasa editor dan kontrol pemulihan di Sampah tetap diperlukan untuk fungsi yang berbeda.

Menu memakai `details` dan `summary`, mengikuti pola native yang digunakan proyek. Tautan memiliki tujuan nyata tanpa role ARIA menu tambahan. JavaScript menutup menu lain, menutup melalui klik/fokus di luar, dan mengembalikan fokus ke pemicu saat Escape digunakan dari dalam menu. Tanpa JavaScript, disclosure dan navigasi tetap bekerja; penutupan otomatis merupakan peningkatan JavaScript.

Pembacaan desain: daftar editorial untuk administrator Bulih Bali, mengikuti Compass, **ENERGY 2 / RHYTHM 2 / MOTION 1**. Instrument Serif mempertahankan hierarki judul, Instrument Sans menjaga keterbacaan kontrol, dan cobalt tetap menjadi aksen tindakan.

Alasan keputusan visual:

- Menu di kanan judul membuat tindakan tersedia sambil mempertahankan judul sebagai fokus.
- Tiga titik adalah pemicu tindakan yang diminta pengguna, bukan indikator status.
- Panel menggunakan warna, radius, dan bayangan yang tersedia. Bayangan hanya membedakan panel yang menumpuk di atas daftar.
- Grid `minmax(0, 1fr) auto` memberi ruang pada judul panjang tanpa mendorong pemicu keluar layar.
- Tidak ada animasi baru; perpindahan perhatian mengikuti tindakan pengguna.

## 3. Perubahan yang diusulkan dan diterapkan

| File/komponen | Hasil |
| --- | --- |
| `resources/views/admin/articles/index.blade.php` | Menu di kanan judul, label aksesibel per artikel, dua tautan Edit/Delete, pemulihan tetap tersedia |
| `public/css/admin.css` | Posisi panel, target 44 px, warna bersama, hover/active/fokus, dan batas lebar viewport |
| `public/js/admin.js` | Satu menu terbuka, penutupan melalui pointer/fokus/Escape, pemulihan fokus |
| `tests/Feature/AdminArticlesTest.php` | Struktur menu, tujuan tautan, kedua bahasa editor, dan tidak adanya menu di Sampah |
| `tests/JavaScript/AdminActionsTest.cjs` | Pemeriksaan perilaku penutupan dan fokus tanpa dependensi baru |

Tidak ada perubahan rute, controller, API publik, tipe, skema database, atau dependensi.

## 4. Tahapan implementasi

1. Struktur daftar diperbarui; metadata, pencarian, pagination, dan keadaan kosong tetap digunakan.
2. Styling dan perilaku menu ditambahkan di sumber asli, tanpa skrip penggantian string pada source/CSS.
3. Tes PHP dan JavaScript ditambahkan; seluruh tes Laravel dan pemeriksaan browser dijalankan.
4. Screenshot ditinjau dan Delivery Gate manual dicatat di bawah.

## 5. Tes dan verifikasi

### Hasil yang benar-benar dijalankan

- Seluruh suite Laravel: **81 tes, 3.105 asersi, lulus**.
- Tes admin terfokus: **9 tes, 156 asersi, lulus**.
- Seluruh tiga file tes JavaScript lulus, termasuk pemeriksaan menu baru dan sembilan kasus section reveal.
- `node --check public/js/admin.js` dan `git diff --check` lulus.
- Browser Chrome terisolasi: **31 klik, delapan kombinasi viewport/preferensi warna, sembilan screenshot, nol error JavaScript/console**.
- Lebar 320, 390, 768, dan 1440 px diperiksa dengan preferensi light/dark. Admin tetap menggunakan tema terang yang memang tersedia; ini bukan penambahan tema gelap.
- Tidak ada overflow horizontal; panel berada di dalam viewport; pemicu dan item menu berukuran minimal 44 px.
- Kontras teks menu terhadap panel, dari warna computed browser: **17,85:1**. Kontras teks pada latar hover sekitar **15,04:1**; outline cobalt terhadap putih **8,44:1**.
- Screenshot desktop 1440 px, ponsel 320/390 px, dan artikel terakhir ditinjau secara visual.

Perintah verifikasi utama:

```powershell
& .\.tools\php84\php.exe -d extension=gd vendor/bin/phpunit --colors=never
node tests/JavaScript/AdminActionsTest.cjs
node --check public/js/admin.js
git diff --check
```

GD tersedia pada PHP portable, tetapi tidak aktif pada konfigurasi default. Parameter `-d extension=gd` mengaktifkannya hanya untuk proses tes; konfigurasi PHP dan `.env` tidak diubah.

Browser menggunakan server `127.0.0.1:8081` dengan database SQLite `:memory:` dan data bertanda `[BROWSER TEST]`. Database pengguna dan data VPS tidak digunakan. Artefak lokal tersedia di `.tools/article-actions/browser-report.json` dan screenshot pada folder yang sama. Folder `.tools` dan `tests` mengikuti konfigurasi Git yang sudah mengabaikannya.

### Bukti klik per elemen

| Elemen/interaksi | Hasil |
| --- | --- |
| Tiga titik | Klik membuka dan menutup panel; isi tepat Edit/Delete |
| Pemicu artikel lain | Menu pertama ditutup; hanya satu menu terbuka |
| Klik di luar | Panel ditutup |
| Space/Enter | Disclosure terbuka melalui keyboard |
| Tab/Shift+Tab | Fokus mengikuti Edit dan Delete, dengan outline 3 px |
| Escape | Panel ditutup; fokus kembali ke pemicu |
| Fokus keluar panel | Panel ditutup tanpa mengambil fokus |
| Edit | Editor Inggris terbuka dengan `locale=en` |
| Tab Indonesia dan Inggris | Editor berpindah ke bahasa yang dipilih |
| Delete | Halaman konfirmasi terbuka; tidak langsung menghapus data |
| Batalkan penghapusan | Kembali ke daftar artikel |
| Pagination/artikel terakhir | Halaman kedua dan menu artikel terakhir berfungsi |
| Sampah/pencarian kosong | Pesan kosong tetap tampil; tidak ada menu artikel yang tidak tersedia |
| JavaScript nonaktif | Disclosure native terbuka dan Edit menavigasi ke editor |

Pemindahan ke Sampah dan pemulihan data juga lulus dalam tes Laravel dengan database terisolasi. Penghapusan data nyata tidak dijalankan melalui browser.

### Delivery Gate antislop: PASS

Gate ini mencakup kontrol yang diubah, daftar artikel terkait, dan alur navigasinya. Ini adalah pemeriksaan manual berbasis kode, tes, pengukuran browser, dan screenshot, bukan skor otomatis atau pengukuran performa produksi.

#### Hard Gate

| Aturan | Status dan bukti |
| --- | --- |
| R-02 | PASS: teks baru dan dokumen bebas karakter em dash |
| R-03 | PASS: empat lebar diperiksa; tidak ada overflow; pemicu/item minimal 44 px |
| R-17 | PASS: tidak ada statistik produk baru; angka verifikasi berasal dari hasil tes |
| R-18 | PASS: tidak ada testimonial atau identitas orang yang dibuat |
| R-23 | PASS: pemicu tiga titik diminta pengguna; logo/gambar yang ada digunakan kembali |
| R-24 | PASS: kedua tautan menuju rute yang tersedia dan telah dibuka |
| R-25 | PASS: kontras teks dan fokus diukur dari warna computed browser, melampaui AA |
| R-26 | PASS: pemicu, Edit, Delete, tab bahasa, dan pembatalan benar-benar dioperasikan |
| R-27 | PASS: keadaan pencarian/Sampah kosong diperiksa; menu langsung tanpa fetch baru; loading navigasi dan penanganan error Laravel tetap digunakan |
| R-28 | PASS: tidak ada FAQ baru |
| R-32 | PASS: Space/Enter, Tab/Shift+Tab, Escape, dan outline fokus 3 px diperiksa |
| R-33 | PASS: source diubah langsung; tidak ada skrip yang menambal source/CSS |
| R-34 | PASS: preferensi perangkat terang/gelap tidak merusak tema terang yang tersedia |
| R-35 | PASS: aplikasi dijalankan; 31 klik dan hasil setiap kontrol dicatat; nol error console |
| R-36 | PASS: tidak ada klaim keamanan, performa, atau kepatuhan baru |
| R-37 | PASS: arah Compass dan dials diumumkan sebelum implementasi |
| R-38 | PASS: tidak ada konten produk dibuat; fixture browser dilabeli dan terisolasi |
| R-39 | PASS: summary/tautan native, nama aksesibel, ikon aria-hidden, pointer dan keadaan hover/active/fokus; tanpa animasi baru |
| R-40 | PASS: tidak ada media baru atau script pihak ketiga; script admin tetap defer; tidak ada skor performa yang diklaim |

#### Purpose-Gate

| Aturan | Status dan bukti |
| --- | --- |
| R-01 | PASS: warna Compass digunakan kembali; tidak ada gradien/glow baru |
| R-04 | PASS: tiga titik mewakili tindakan artikel yang diminta; tidak ada pustaka ikon baru |
| R-06 | PASS: font Instrument mempertahankan identitas dan hierarki editorial |
| R-07 | PASS: tidak ada pola latar baru |
| R-08 | PASS: tidak ada panah dekoratif |
| R-09 | PASS: tidak ada badge baru |
| R-10 | PASS: tidak ada glassmorphism |
| R-12 | PASS: bayangan panel memisahkan lapisan dropdown, dengan alasan tertulis |
| R-13 | PASS: tidak ada glow |
| R-14 | PASS: daftar artikel yang ada dipertahankan; tidak ditambah kartu fitur |
| R-19 | PASS: MOTION 1, tidak ada animasi atau gerak berulang |
| R-22 | PASS: tidak ada ilustrasi baru |

#### Liveliness

| Pemeriksaan | Status dan bukti |
| --- | --- |
| Dials eksplisit | PASS: ENERGY 2 / RHYTHM 2 / MOTION 1 |
| Sesuai dials | PASS: daftar/editor tetap editorial, tindakan ringan, tanpa animasi baru |
| Fokus layar | PASS: judul pengelolaan dan artikel tetap menonjol; pemicu tindakan lebih kecil |
| Ruang struktural | PASS: jarak judul, metadata, dan antarartikel tetap dipertahankan |
| Aksen disengaja | PASS: cobalt tetap pada tindakan utama dan fokus |
| Motif identitas | PASS: tipografi Instrument dan palet Compass konsisten dengan admin |
| Design Read | PASS: dicatat sebelum perubahan sumber |

#### Craftsmanship dan Quality Locks

| Pemeriksaan | Status dan bukti |
| --- | --- |
| C-1 | PASS: posisi, tipografi, warna, dan bayangan mempunyai alasan tertulis |
| C-2 | PASS: semua kontrol yang diubah memiliki perilaku yang diperiksa |
| C-3 | PASS: tidak ada section baru; menu melayani pengelolaan artikel |
| C-4 | PASS: ukuran kecil/besar, judul panjang, keyboard, keadaan kosong, dan tanpa JavaScript diperiksa |
| C-5 | PASS: fixture jelas bertanda; klaim hasil berasal dari tes yang dijalankan |
| R-05 | PASS: mempertahankan daftar berbasis artikel, tanpa template dashboard tambahan |
| R-11 | PASS: radius kecil mengikuti token desain yang ada |
| R-15 | PASS: label tindakan tepat Edit dan Delete sesuai permintaan |
| R-16 | PASS: tidak ada buzzword baru |
| R-20 | PASS: identitas Bulih Bali/Compass dipertahankan, screenshot ditinjau |
| R-21 | PASS: tidak menambah atau mengubah kebijakan tema pada perubahan menu ini |
| R-29 | PASS: palet yang ada digunakan kembali; tidak menambah warna |
| R-30 | PASS: tidak meniru produk lain; perubahan mengikuti UI Bulih Bali yang ada |
| R-31 | PASS: alasan seluruh keputusan visual utama dicatat di bagian desain |

Supplement antislop-ui lulus untuk cakupan perubahan ini: menu memiliki fungsi nyata, tidak ada dekorasi/data baru, dan ketahanan serta keterbacaan diperiksa. Antislop-code tidak memerlukan pembersihan komentar: tidak ada komentar produksi yang ditambahkan atau diubah.

## 6. Keputusan, asumsi, dan risiko

- Antislop `during` dan bahasa awal Inggris dipilih pengguna pada sesi ini; ponytail memakai tingkat `full`.
- Delete tetap soft delete melalui konfirmasi, fingerprint, CSRF, dan transaksi yang sudah ada. Foto dan kedua bahasa tetap dapat dipulihkan.
- Tidak ada migrasi database atau perubahan pengaturan server yang diperlukan untuk menu ini.
- Implementasi belum diterapkan ke VPS. Image Docker perlu dibangun ulang dan layanan app/scheduler dibuat ulang melalui alur deployment yang sudah didokumentasikan agar source baru digunakan.
- Firefox dan Safari belum diuji; pemeriksaan browser menggunakan Chrome terisolasi. Lighthouse dan Web Vitals produksi tidak diukur.
