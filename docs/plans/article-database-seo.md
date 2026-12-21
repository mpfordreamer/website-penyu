# Database Artikel dan SEO Bulih Bali

## 1. Ringkasan dan tujuan

Tiga artikel bilingual dipindahkan dari file terjemahan ke database Laravel. URL, font Instrument, palet Compass, tujuh section homepage, navigasi responsif, dan reservasi WhatsApp dipertahankan. Konten diperbaiki untuk membantu pembaca memahami konservasi dan merencanakan kunjungan.

Kriteria penerimaan meliputi enam versi artikel tersedia, penulis dan tanggal tersimpan, publikasi independen per bahasa, impor draf yang aman, dan metadata yang konsisten dengan isi terlihat. Antislop menggunakan mode `during` dari pilihan sesi. Ponytail menggunakan tingkat `full`.

Arah tampilan menggunakan editorial Compass untuk calon pengunjung konservasi. ENERGY 2, RHYTHM 2, dan MOTION 2 mempertahankan hierarki tipografi, variasi komposisi yang sudah ada, serta motion yang sudah mendukung reduced motion. Penulis dan tanggal menjadi informasi pendukung, tanpa dekorasi atau kontrol tambahan. Referensi Compass dipertahankan sesuai arahan pemilik.

## 2. Analisis dan desain teknis

Sebelumnya artikel dibaca dari `articles.items` pada file terjemahan. Database artikel belum tersedia. Tabel experiences dan inquiries tetap utuh.

### Tabel `articles`

Identitas, penulis, dan gambar digunakan bersama oleh kedua bahasa.

| Kolom | Tipe Laravel | Aturan | Fungsi |
|---|---|---|---|
| `id` | `id` | Primary key | Identitas internal artikel |
| `slug` | `string(255)` | Wajib dan unik | URL stabil artikel |
| `writer_name` | `string(255)` | Nullable pada draf | Nama penulis atau organisasi |
| `writer_type` | `string(20)` | Nullable pada draf | `Person` atau `Organization` untuk atribusi dan JSON-LD |
| `image_index` | `unsignedSmallInteger` | Nullable | Indeks foto pada konfigurasi galeri |
| `created_at` | `timestamp` | Dikelola Laravel | Waktu record database dibuat |
| `updated_at` | `timestamp` | Dikelola Laravel | Waktu metadata record berubah |

### Tabel `article_translations`

Konten, status, serta tanggal disimpan terpisah untuk masing-masing bahasa.

| Kolom | Tipe Laravel | Aturan | Fungsi |
|---|---|---|---|
| `id` | `id` | Primary key | Identitas versi bahasa |
| `article_id` | `foreignId` | Mengacu ke `articles.id` | Relasi artikel |
| `locale` | `string(2)` | `en` atau `id` | Bahasa konten |
| `topic` | `string(100)` | Wajib | Label topik |
| `title` | `string(255)` | Wajib | Judul H1 |
| `summary` | `text` | Wajib | Pengantar dan ringkasan daftar |
| `meta_title` | `string(255)` | Wajib | Judul SEO |
| `meta_description` | `text` | Wajib | Deskripsi SEO |
| `sections` | `json` | Array bagian yang valid | `heading` dan array `paragraphs` berupa teks |
| `sources` | `json` | Nullable | Array referensi dengan `name` dan `url` |
| `status` | `string(20)` | Default `draft` | `draft` atau `published` |
| `reviewed_at` | `timestamp` | Nullable | Waktu persetujuan manusia |
| `published_at` | `timestamp` | Nullable | Publikasi pertama versi bahasa |
| `content_updated_at` | `timestamp` | Nullable | Perubahan substantif konten atau metadata SEO |
| `created_at` | `timestamp` | Dikelola Laravel | Waktu record terjemahan dibuat |
| `updated_at` | `timestamp` | Dikelola Laravel | Waktu record terjemahan berubah |

Unique constraint `(article_id, locale)` mencegah terjemahan ganda. Indeks `(locale, status, published_at)` membantu query publikasi. Penghapusan artikel induk menghapus terjemahannya melalui foreign key. Tidak ada antarmuka penghapusan baru.

Penulis disimpan langsung tanpa tabel akun tambahan. Publikasi baru memerlukan nama penulis nyata dan tipe yang valid. Penulis awal diasumsikan organisasi Bulih Bali.

Timestamp disimpan dalam UTC dan tanggal terlihat mengikuti locale serta timezone aplikasi. Tanggal asli publikasi artikel lama tidak diketahui sehingga `published_at` tetap kosong. `created_at` tidak digunakan sebagai tanggal terbit. Tanggal perubahan artikel awal mencatat revisi SEO saat impor. Impor identik dan publikasi ulang tidak mengubah tanggal.

## 3. Perubahan yang diusulkan dan diterapkan

### Perbaikan konten

| Artikel | Arah editorial |
|---|---|
| Penyelamatan dan rehabilitasi | Ancaman dan proses perawatan. Klaim organisasi diatribusikan kepada sumber Bulih Bali |
| Penyu sisik dan habitat laut | Habitat serta ancaman konservasi. Klaim pelepasliaran lima penyu dan tautan BKSDA yang mengembalikan 404 dihapus. NOAA menjadi referensi biologi umum |
| Kunjungan bertanggung jawab | Persiapan, kesejahteraan satwa, dan konfirmasi WhatsApp. Panduan pengunjung tetap menjadi halaman pendukung |

Pembuka menjawab kebutuhan pembaca dan setiap artikel memiliki tujuan yang berbeda. Tidak ada jumlah kata wajib, generator halaman lokasi, statistik baru, atau janji kegiatan yang tidak terverifikasi. Konten paus dan pengulangan klaim pada About/Donation dicatat sebagai temuan editorial terpisah dan dipertahankan sesuai permintaan terdahulu.

### Komponen yang terdampak

| Komponen atau berkas | Perubahan |
|---|---|
| Model Article, ArticleTranslation, dan migrasi artikel | Skema, relasi, cast JSON, query publikasi |
| ArticleImporter dan perintah artikel | Validasi, transaksi, impor, tinjauan, publikasi manual |
| PageController serta view homepage/artikel | Database menggantikan file terjemahan, pagination, artikel terkait |
| Layout, navigation, language-switcher, dan SecurityHeaders | Penulis, tanggal, canonical, OG, hreflang, JSON-LD, serta CSP |
| Data awal dan file terjemahan artikel | Isi berada dalam data awal database, file terjemahan berisi label antarmuka |
| CheckRelease, routing Vercel, README, dan tes | Kebutuhan database persisten, robots dinamis, dokumentasi, pengujian |

### Perintah editorial

| Perintah | Perilaku |
|---|---|
| `articles:import-current` | Mengisi tiga artikel dengan kedua bahasa, mempertahankan status tampil awal, melewati terjemahan yang sudah tersedia |
| `articles:import {file} --dry-run` | Memvalidasi dan melaporkan perubahan tanpa menulis database |
| `articles:import {file}` | Membuat atau memperbarui draf menggunakan transaksi |
| `articles:review {slug} {locale}` | Menampilkan konten tersimpan, penulis, metadata, tanggal, dan referensi |
| `articles:publish {slug} {locale}` | Tindakan persetujuan manual dan publikasi satu bahasa |

Impor memakai array JSON yang memuat slug, locale, konten, metadata SEO, referensi, serta penulis/gambar opsional. Status dan tanggal persetujuan tidak diterima dari input. Contoh struktur konten tersedia di `database/seeders/data/articles.json`. File yang sama melalui importer umum menghasilkan draf, sedangkan perintah impor awal menangani pemindahan artikel yang sudah tampil.

JSON rusak, input non-array, locale tidak didukung, duplikasi, metadata bersama yang bertentangan, protokol URL berbahaya, serta field tidak dikenal ditolak. Importer tidak mengambil URL sumber melalui jaringan. Kegagalan membatalkan transaksi.

Perubahan konten terbit ditolak. Penulis dan gambar bersama juga tidak boleh diubah melalui impor jika artikel mempunyai versi terbit. Impor konten yang identik tetap aman. Pengelolaan revisi artikel terbit belum tersedia.

### Halaman dan SEO

- URL `/{locale}/articles`, `/{locale}/articles/{slug}`, dan `/sitemap.xml` tetap. Ketiga slug lama dipertahankan.
- Query publikasi dipakai bersama oleh homepage, daftar, artikel terkait, dan sitemap. Draf serta tanggal publikasi masa depan tidak tampil.
- Daftar berisi sembilan artikel per halaman, homepage maksimal tiga, dan artikel terkait maksimal dua. Artikel baru diurutkan menurut tanggal terbit, artikel lama tanpa tanggal mempertahankan urutan awal.
- Versi bahasa yang belum terbit menghasilkan 404 pada URL detail. Pengalih bahasa menuju daftar bahasa tujuan dengan label yang jelas. Hreflang hanya mencantumkan versi terbit.
- Penulis dan tanggal yang diketahui tampil pada artikel. Canonical, OG, dan sitemap memakai APP_URL. Pagination mempunyai canonical sendiri. Hreflang daftar hanya dipasang pada halaman pertama.
- JSON-LD Article dan BreadcrumbList mengikuti isi terlihat, memakai encoding aman, serta hash SHA-256 pada CSP tanpa unsafe-inline.
- Robots disajikan Laravel, membuka halaman publik produksi, dan membatasi inquiry. Lingkungan lokal serta halaman error tetap noindex. Routing Vercel diteruskan ke Laravel untuk robots.
- Komponen gambar memakai metadata galeri yang ada dan fallback JavaScript yang sudah tersedia. Keadaan kosong dijelaskan. Kegagalan database menghasilkan error, tanpa menyamar sebagai daftar kosong.
- Tautan Baca artikel yang mengulang tindakan judul dihapus. Navigasi header/footer, tautan foto/judul, dan CTA reservasi tetap mempunyai kegunaan pada konteks masing-masing.

## 4. Tahapan implementasi

1. Database dan konten menghasilkan model, migrasi, dan enam versi konten yang diperbaiki.
2. Perintah editorial menghasilkan impor aman, dry-run, tinjauan, dan publikasi manual.
3. Integrasi halaman menghasilkan atribusi, tanggal, metadata, sitemap, dan perilaku bahasa yang konsisten.
4. Verifikasi mencakup regresi, database terisolasi, browser, dan kesiapan rilis.

Database SQLite lokal diverifikasi sebelum migrasi dan dicadangkan menggunakan VACUUM INTO. Migrasi artikel dijalankan tanpa reset. Impor awal menghasilkan tiga artikel serta enam terjemahan. Data experiences dan inquiries tetap berjumlah nol sesuai baseline. Produksi menggunakan MySQL persisten sesuai konfigurasi proyek. Tidak ada deployment atau perubahan .env.

## 5. Tes dan verifikasi

### Hasil yang sudah dijalankan

- Baseline sebelum perubahan menghasilkan 49 tes lulus dan satu gagal karena fixture hero mengacu ke foto lama yang sudah tidak tersedia. Fixture diperbaiki memakai gambar valid tanpa mengubah hero.
- Setelah implementasi, 65 tes Laravel lulus dengan 2.860 asersi. Empat belas tes artikel baru mencakup impor awal, idempotensi, transaksi, perlindungan konten terbit, penulis, tanggal, publikasi per bahasa, pagination, sitemap, JSON-LD, CSP, robots, fallback, dan error database.
- Sembilan tes JavaScript lulus. Percobaan sandbox awal gagal karena spawn EPERM, kemudian berhasil dengan izin proses yang sesuai.
- Pint dijalankan pada berkas PHP baru dan tes artikel. Pemeriksaan akhir Pint dan `git diff --check -- .` lulus.
- Sumber NOAA penyu sisik, panduan NOAA untuk pengamatan satwa, dan Purple Dive berhasil diperiksa dengan HTTP 200. Klaim organisasi belum diverifikasi secara independen.
- Browser menghasilkan 144 kombinasi tampilan lulus pada EN/ID, preferensi perangkat terang/gelap, dan lebar 320/390/768/1440. Matriks mencakup homepage, About, Contact, Donation, Gallery, daftar artikel, serta ketiga detail artikel. Font, palet terang tetap, satu H1, dimensi gambar, target kontrol, dan struktur tujuh section diperiksa.
- Sebanyak 68 klik tercatat. Tautan judul/foto daftar, artikel terkait, sumber, breadcrumb, halaman pendukung, pengalih bahasa, menu ponsel, pagination, reservasi, dan chat diperiksa. Fokus keyboard, Enter, serta Escape diperiksa pada kontrol terkait. Tidak ada pesan WhatsApp dikirim.
- Database browser terpisah digunakan untuk pagination, terjemahan belum tersedia, dan keadaan kosong EN/ID. Artikel tetap dapat dibaca tanpa JavaScript. Kegagalan gambar menampilkan fallback tanpa menghilangkan isi artikel. Forced colors dan reduced motion diperiksa.
- Keenam screenshot daftar, artikel penyelamatan, dan panduan kunjungan pada 390/1440 telah ditinjau. Hasil mempertahankan komposisi Compass serta foto yang sudah digunakan.
- Laporan mencatat nol error aplikasi, 105 error dari skrip adblock360 yang disisipkan lingkungan browser, dan 318 error jaringan. Sumber skrip diperiksa untuk memastikan penanda adblock360. Error jaringan terutama berasal dari proxy yang sengaja memblokir tujuan eksternal serta skenario 404/gambar gagal. Seluruh browser tidak dinyatakan bebas error.
- Verifikasi ulang database persisten memastikan tiga artikel, enam versi terbit, konten sesuai JSON awal, cadangan tersedia, dan jumlah experiences/inquiries sama dengan baseline. Tanggal publikasi serta tinjauan asli tetap kosong.

### Bukti dan perintah pemeriksaan

| Pemeriksaan | Perintah atau bukti | Hasil |
|---|---|---|
| Regresi Laravel | `.tools/php84/php.exe vendor/bin/phpunit` | 65 tes, 2.860 asersi lulus pada pengulangan terakhir |
| JavaScript | `node --test tests/JavaScript/SectionRevealTest.cjs` | 9 tes lulus |
| Format PHP | `.tools/php84/php.exe vendor/bin/pint --test` pada berkas baru dan tes artikel | Lulus pada berkas yang diperiksa |
| Whitespace | `git diff --check -- .` | Lulus |
| Database lokal | `.tools/article-database/verify-current.php` | Konten, jumlah, tanggal, dan cadangan cocok |
| Matriks browser | `.tools/article-database/browser-matrix-report.json` | 144 kombinasi lulus |
| Interaksi dan keadaan | `.tools/article-database/browser-report.json` | 68 klik dan 7 kelompok skenario |
| Screenshot | `.tools/article-database/display-390-*.png` dan `display-1440-*.png` | 6 gambar ditinjau |

Bukti lokal dan database pengujian berada di `.tools`, sehingga tidak masuk Git. Matriks lengkap dijalankan sekali. Pengulangan interaksi berikutnya menggunakan hasil matriks tersimpan karena kode UI produksi tidak berubah.

### Delivery Gate

Delivery Gate manual berikut berlaku pada perubahan database, artikel, dan komponen bersama yang terdampak. UI lain dipertahankan dan mendapat pemeriksaan regresi tampilan. Tidak ada klaim sertifikasi WCAG atau pengukuran performa produksi.

#### Hard Gate

| Aturan | Status | Bukti |
|---|---|---|
| R-02 | PASS | Konten artikel hasil impor menggunakan kalimat biasa tanpa em dash |
| R-03 | PASS | Tidak ada overflow pada 144 kombinasi. Kontrol terlihat mempunyai tinggi minimal 44px |
| R-17 | PASS | Klaim jumlah pelepasliaran yang tidak terverifikasi dihapus. Tidak ada statistik baru |
| R-18 | PASS | Artikel dan komponen baru tidak memuat testimoni buatan |
| R-23 | PASS | Menggunakan foto dan navigasi yang sudah disetujui, tanpa membuat aset baru |
| R-24 | PASS | Route navigasi tetap tersedia dan halaman pendukung diuji |
| R-25 | PASS | Formula luminansi browser memeriksa teks artikel. Checker memverifikasi muted/page 4,51 dan action/page 8,00 |
| R-26 | PASS | 68 klik mencatat tujuan atau perilaku nyata, termasuk pagination, menu, bahasa, reservasi, dan chat |
| R-27 | PASS | Keadaan kosong bilingual dan fallback gambar diuji. HTML dirender server, tanpa pemuatan artikel asinkron. Error database tetap menghasilkan error |
| R-28 | PASS | Tidak ada FAQ generik baru |
| R-32 | PASS | Fokus outline solid, aktivasi Enter, penutupan menu melalui Escape, dan navigasi native diuji |
| R-33 | PASS | Perubahan aplikasi ditulis dalam sumber PHP, Blade, dan CSS. Skrip lokal hanya menguji aplikasi |
| R-34 | PASS | Palet terang tetap diuji pada preferensi perangkat terang/gelap. Tidak ada kontrol tema |
| R-35 | PASS | Aplikasi dijalankan, tes diulang, 144 kombinasi dan 68 klik direkam, enam screenshot ditinjau |
| R-36 | PASS | Tidak ada klaim performa, keamanan, peringkat SEO, atau kepatuhan yang dibuat tanpa pengukuran |
| R-37 | PASS | Referensi Compass serta ENERGY 2 / RHYTHM 2 / MOTION 2 dicatat dan dipertahankan |
| R-38 | PASS | Klaim organisasi dalam artikel diberi atribusi. Penulis awal dinyatakan sebagai asumsi |
| R-39 | PASS | Kontrol native bernama, cursor pointer, dimensi gambar/alt, lang, title, landmark, dan reduced motion diperiksa melalui sumber serta browser |
| R-40 | PASS | Gambar artikel mempunyai dimensi. Foto detail eager dengan fetchpriority high. Tidak ada skrip pihak ketiga baru atau angka performa tanpa pengukuran |

#### Purpose-Gate

| Aturan | Status | Alasan dan bukti |
|---|---|---|
| R-01 | PASS | Tidak menambah gradient atau glow |
| R-04 | PASS | Tidak menambah ikon dekoratif. Chat tetap menjalankan fungsi kontak yang sudah disetujui |
| R-06 | PASS | Instrument Serif mempertahankan suara editorial headline, Sans menjaga keterbacaan isi |
| R-07 | PASS | Tidak menambah pola grid latar dekoratif |
| R-08 | PASS | Tidak menambah panah dekoratif pada CTA |
| R-09 | PASS | Topik membantu membedakan artikel, tanpa capsule badge baru |
| R-10 | PASS | Tidak menambah glassmorphism |
| R-12 | PASS | Bayangan foto yang sudah ada membedakan tepi media dari latar. Teks dan metadata tidak diberi elevasi |
| R-13 | PASS | Tidak menambah glow pada komponen |
| R-14 | PASS | Daftar memakai pola editorial konsisten untuk membandingkan artikel. Homepage mempertahankan foto utama dan artikel pendamping |
| R-19 | PASS | Tidak menambah animasi. Motion yang ada tetap mengikuti reduced motion |
| R-22 | PASS | Memakai dokumentasi penyu yang relevan, tanpa ilustrasi generik |

#### Liveliness dan Craftsmanship

| Pemeriksaan | Status | Bukti |
|---|---|---|
| Dials dan arah desain | PASS | ENERGY 2 / RHYTHM 2 / MOTION 2 mengikuti Compass yang sudah dipilih |
| Titik fokus | PASS | Headline dan foto utama memimpin daftar/detail pada screenshot desktop dan ponsel |
| Ruang dan ritme | PASS | Batas antarrangkuman, lebar prose, serta kolom detail/CTA memisahkan jenis informasi |
| Aksen dan identitas | PASS | Cobalt untuk tindakan, Instrument Serif serta foto konservasi menjadi identitas berulang |
| C-1 | PASS | Komposisi, metadata, dan CTA mempunyai alasan keterbacaan atau fungsi editorial |
| C-2 | PASS | Kontrol yang terdampak diuji dengan tujuan nyata |
| C-3 | PASS | Artikel, referensi, tautan pendukung, dan reservasi melayani kebutuhan calon pengunjung |
| C-4 | PASS | Responsif, keadaan kosong, fallback, bahasa belum terbit, forced colors, serta navigasi tanpa JavaScript diuji |
| C-5 | PASS | Sumber ditampilkan. Asumsi penulis dan tanggal tidak diketahui diungkapkan |
| R-05 | PASS | Struktur homepage dan komposisi editorial yang disetujui tetap. Tidak menambah section template |
| R-11 | PASS | Sudut Compass tetap kecil. Tidak menambah bentuk pill |
| R-15 | PASS | CTA reservasi yang spesifik dipertahankan. Tautan Baca artikel yang berulang dihapus |
| R-16 | PASS | Revisi artikel tidak menggunakan buzzword marketing AI |
| R-20 | PASS | Foto konservasi, isi Nusa Penida, dan suara editorial membentuk identitas Bulih Bali |
| R-21 | PASS | Tema terang tetap sesuai pilihan pemilik |
| R-29 | PASS | Palet glacier/slate/cobalt tetap, tanpa warna baru |
| R-30 | PASS | Adaptasi Compass mengikuti permintaan eksplisit pemilik |
| R-31 | PASS | Alasan font, foto, kolom, dan metadata tertulis dalam dokumen ini |

#### Antislop Human

| Pemeriksaan | Status | Bukti dan batas |
|---|---|---|
| Kontras teks | PASS | Pairing artikel diperiksa dengan formula browser. Muted `#64748B` pada `#F7F9FC` menghasilkan 4,51. Cobalt pada latar menghasilkan 8,00 |
| Kontrol dan fokus | PASS | Cobalt/latar 8,00 memenuhi 3,00 untuk fokus/batas kontrol. Putih pada hover `#0055CC` menghasilkan 6,62 dan pada pressed `#003B8E` menghasilkan 10,42 |
| Keyboard | PASS | Enter mengikuti tautan, Escape menutup menu dan mengembalikan fokus, outline terlihat. Kontrol menggunakan elemen native |
| Keadaan data | PASS | Pesan kosong EN/ID, fallback foto, 404 versi belum terbit, dan error database diuji. Tidak ada spinner tanpa konteks |
| Zoom dan reflow | PASS | Tidak ada pembatas zoom baru. Unit rem/clamp dan lebar 320 diuji. Skenario tambahan 200% menggunakan page scale, sehingga pengujian text-only zoom atau perangkat nyata belum dibuktikan |
| Affordance dan motion | PASS | Cursor pointer, nama kontrol, target minimal 44px, hover/active yang ada, forced colors, dan reduced motion diperiksa |

Perubahan artikel tidak menambah input. Pengujian keyboard layar pada formulir lain tidak termasuk cakupan ini. Kelulusan manual di atas tidak menyatakan seluruh website memenuhi setiap kriteria WCAG. Gangguan skrip lingkungan browser tetap dilaporkan terpisah.

## 6. Keputusan, asumsi, dan risiko

- Informasi penulis bersama dipilih karena kedua bahasa merupakan versi artikel yang sama. Penulis berbeda per bahasa belum termasuk cakupan.
- Organisasi penulis awal adalah Bulih Bali sebagai asumsi yang dicatat. Nama individu dan kredensial tidak dibuat-buat.
- Prioritas SEO mendukung calon pengunjung dan reservasi WhatsApp. Hasil peringkat maupun kutipan AI tidak dijanjikan.
- n8n/Make, panel admin, akun penulis, generator AI, jadwal penerbitan, dan versi revisi artikel terbit belum dibuat.
- Database menjadi dependensi homepage dan halaman artikel. SQLite pada Vercel tidak digunakan untuk penyimpanan produksi.
- Domain produksi belum dikonfirmasi. APP_URL tidak diubah dan domain referensi tidak dianggap sebagai domain deployment.
- Hak penggunaan media dan klaim operasional organisasi tetap memerlukan verifikasi pemilik. Tidak ada gambar baru dibuat atau diunduh pada implementasi ini.
- Tes aplikasi tidak lagi diabaikan Git agar pengujian fitur baru dapat disimpan bersama implementasinya. Tooling lokal, cadangan SQLite, dan bukti browser tetap berada di folder .tools yang diabaikan Git.
- Volume pencarian, visibilitas AI aktual, performa produksi, dan kompatibilitas eksekusi MySQL belum diukur.
- Skrip lingkungan adblock360 dan kegagalan proxy memengaruhi log browser. Nol error aplikasi tidak berarti nol error pada seluruh lingkungan.
