# Bulih Bali

Website Laravel 13 untuk kunjungan wisata dan edukasi konservasi penyu di Bulih Bali. Homepage memuat hero, masalah dan solusi, detail kunjungan, lokasi, dokumentasi, artikel, dan ajakan reservasi. Reservasi dilakukan melalui WhatsApp lalu dikonfirmasi bersama tim. About, Contact, Donation, dan Gallery mempertahankan konten pendukung sebelumnya. Bahasa Inggris menjadi bahasa utama dengan terjemahan Indonesia. `/` mengarahkan ke `/en`.

## Admin artikel dan Docker

Backend lokal sekarang menggunakan Docker dengan PHP 8.4, Apache, MySQL 8.4, dan scheduler Laravel. Buka [admin artikel](http://127.0.0.1:8080/admin) dan gunakan username `balibulihpenyu` dengan password yang diberikan sebelumnya. Password tidak disimpan sebagai teks biasa dalam source atau dokumentasi.

| Layanan Compose | Nama container | Fungsi |
| --- | --- | --- |
| `app` | `bulih-bali-app` | Backend Laravel dan Apache yang melayani website serta admin |
| `db` | `bulih-bali-db` | Database MySQL untuk artikel, akun, dan analitik |
| `scheduler` | `bulih-bali-scheduler` | Menjalankan jadwal Laravel di latar belakang |

Nama container ditetapkan tanpa akhiran nomor. Nama layanan tetap sama sehingga perintah Compose dan koneksi `DB_HOST=db` tetap berlaku. Konfigurasi ini menyediakan satu instance setiap layanan pada satu mesin Docker.

Scheduler memakai image aplikasi yang sama dengan proses `php artisan schedule:work`. Tugas harian yang aktif membersihkan analitik di luar retensi 90 hari. Percobaan ulang notifikasi dan pembersihan permintaan kunjungan hanya dijalankan jika fitur terkait diaktifkan. Setiap menit, scheduler juga mengirim topik artikel ke mesin penulis dan mengambil hasilnya, bila `ARTICLE_ENGINE_URL` diisi.

Database lokal ditetapkan sebagai `bulih` dalam Compose dan `.env.docker`. Penetapan tersebut mencegah variabel `DB_DATABASE` pada terminal, misalnya path SQLite, mengubah database yang diperiksa container MySQL. Volume `bulih-bali_mysql_data` dan `bulih-bali_app_storage` tetap digunakan. Perubahan nama container ini berlaku untuk Docker lokal. Deployment Vercel versi admin terbaru belum diuji.

Bukti pemeriksaan nama, kesehatan layanan, dan preservasi data tersedia dalam [implementasi nama container Docker](docs/plans/docker-container-names.md).

Admin menyediakan tambah dan edit artikel, upload foto, pratinjau privat, penerbitan bahasa Inggris dan Indonesia secara terpisah, Sampah, pemulihan, serta [analisis klik](http://127.0.0.1:8080/admin/analytics). Palet Compass dan font Instrument sama dengan website utama. Admin memakai autentikasi Laravel, tanpa registrasi publik atau akun pelanggan.

Tiga artikel dan enam terjemahan sudah dipindahkan dari SQLite ke MySQL dan diverifikasi. `.env.docker` sudah disiapkan untuk mesin ini dan diabaikan Git. Jangan menimpa file tersebut atau mengganti kunci aplikasi yang sudah digunakan.

Untuk menjalankan kembali layanan yang sudah dibangun, gunakan perintah berikut dari folder proyek.

```powershell
docker compose --env-file .env.docker up -d
docker compose --env-file .env.docker ps
```

Source dimasukkan ke image. Setelah mengubah kode, bangun ulang aplikasi dan pertahankan volume data.

```powershell
docker compose --env-file .env.docker build app
docker compose --env-file .env.docker run --rm app php artisan migrate --force
docker compose --env-file .env.docker up -d app scheduler
```

Jangan menjalankan server PHP lama pada port 8080 bersamaan dengan Docker. `docker compose down` mempertahankan volume bernama, sedangkan opsi `-v` menghapus data dan tidak digunakan dalam alur ini. Contoh konfigurasi untuk instalasi baru tersedia di `.env.docker.example`. Isi rahasia dan kunci yang valid sebelum menjalankan instalasi baru.

### Jika terminal gagal membuka port 8080

Pesan `Failed to listen on 127.0.0.1:8080` dapat muncul ketika `artisan serve` mencoba membuka port yang sudah dipakai container aplikasi. Pada pemeriksaan proyek ini, Docker menjalankan website di port 8080 dan halaman admin mengembalikan HTTP 200.

Gunakan perintah Docker pada bagian ini untuk menjalankan backend, lalu buka `http://127.0.0.1:8080/admin`. Server berjalan di latar belakang setelah `up -d`, sehingga terminal boleh ditutup. Tulis perintah PowerShell dalam satu baris tanpa tanda `\` tambahan di akhir. Pertahankan layanan Docker dan volume database yang sudah tersedia.

Analitik mencatat tampilan halaman dan klik CTA reservasi/WhatsApp secara first-party, tanpa cookie analitik atau identitas pengunjung lintas halaman. Laporan memakai tujuh hari lengkap hingga kemarin dalam WITA, dengan retensi 90 hari. Klik WhatsApp belum membuktikan reservasi dikonfirmasi. Data sebelum aktivasi tidak tersedia, sehingga laporan awal dapat kosong.

Verifikasi terakhir menghasilkan 80 tes dengan 3.055 asersi pada SQLite dalam memori, 29 tes dengan 369 asersi pada MySQL khusus pengujian, serta pemeriksaan browser pada empat lebar layar. Login akun sebenarnya, transfer data, dan persistensi volume setelah pembuatan ulang container sudah diperiksa. Cadangan SQLite, dump MySQL, dan arsip foto tersedia secara lokal di `.tools/docker-transfer/` dan diabaikan Git. Dump MySQL berhasil dipulihkan ke database pengujian terpisah.

Dokumen [implementasi admin dan analitik](docs/plans/admin-articles-click-analytics.md) memuat skema tabel, termasuk penulis dan tanggal, definisi metrik, bukti pengujian, dan Delivery Gate manual. Verifikasi ini tidak mencakup deployment, audit pembaca layar, trafik produksi, atau konfirmasi reservasi otomatis.

## Tulis artikel dengan AI

Ketik topiknya saja. Hasilnya selalu draf bahasa Inggris dan Indonesia, dan manusia yang menerbitkan.

- **Tim atau klien:** isi **Topik artikel** di halaman admin artikel, lalu klik **Tulis artikel**. Tahapnya diperbarui sekitar satu menit sekali. Setelah selesai, klik **Buka draf** dan baca **Perlu diperiksa** serta **Bukti dari sumber**.
- **Dari VS Code:** ketik `/tulis-artikel` dan topiknya di Claude Code. Hasilnya tersimpan di `database/ai-articles/<slug>.json`. Masukkan sebagai draf dengan `php artisan articles:import database/ai-articles/<slug>.json`.

Kotak topik memerlukan mesin penulis dari proyek terpisah, SEO-Automation, serta dua nilai di environment. Bila `ARTICLE_ENGINE_URL` kosong, kotaknya tidak tampil dan website berjalan seperti biasa.

| Nilai | Isi |
|---|---|
| `ARTICLE_ENGINE_URL` | Alamat mesin, misalnya `http://seo-automation:8080` |
| `ARTICLE_ENGINE_TOKEN` | Token yang sama dengan `TOKEN_PENYU` di mesin |

Pengaturan gaya, fakta usaha, dan kategori untuk skill ada di `.claude/skills/tulis-artikel/website.json`. Folder skill itu salinan dari SEO-Automation, jadi ubah di sana lalu salin ulang. Langkah pemasangan di server ada di [panduan VPS](docs/deployment/ubuntu-24-04.md).

## Database artikel dan SEO

Artikel memakai tabel `articles` dan `article_translations`, termasuk nama penulis, tipe penulis, konten, metadata SEO, status, dan tanggal publikasi/tinjauan/perubahan per bahasa. Artikel Inggris dan Indonesia dapat diterbitkan secara terpisah. Artikel awal menggunakan Bulih Bali sebagai organisasi penulis. Tanggal publikasi asli yang belum diketahui tetap kosong.

Skema lengkap, keputusan, dan bukti verifikasi tersedia pada [database artikel dan SEO](docs/plans/article-database-seo.md).

Setelah memverifikasi target database dan membuat cadangan, jalankan migrasi tanpa reset lalu impor artikel awal.

```powershell
.\.tools\php84\php.exe artisan migrate --no-interaction
.\.tools\php84\php.exe artisan articles:import-current
```

Perintah impor awal mengisi tiga artikel dengan enam versi bahasa dan tidak menimpa terjemahan yang sudah tersedia. Struktur JSON tersedia pada `database/seeders/data/articles.json`. Impor berikutnya menghasilkan draf.

```powershell
.\.tools\php84\php.exe artisan articles:import "path/to/articles.json" --dry-run
.\.tools\php84\php.exe artisan articles:import "path/to/articles.json"
.\.tools\php84\php.exe artisan articles:review "article-slug" en
.\.tools\php84\php.exe artisan articles:publish "article-slug" en
```

Manusia memeriksa isi dan sumber sebelum menjalankan publikasi. File impor tidak menerima status atau tanggal persetujuan. Artikel terbit dan metadata bersama yang dapat memengaruhinya dilindungi dari perubahan melalui importer. Pembaruan artikel terbit sekarang tersedia melalui admin dengan konfirmasi tinjauan.

Homepage, daftar artikel, artikel terkait, dan sitemap hanya menampilkan versi terbit. Metadata mencakup gambar artikel, penulis, tanggal yang diketahui, canonical, hreflang, dan JSON-LD. Lingkungan lokal tetap noindex. Halaman yang memerlukan database tidak menyamarkan kegagalan koneksi sebagai daftar kosong.

Database persisten sekarang diperlukan untuk homepage dan artikel. Produksi memakai MySQL sesuai konfigurasi proyek, termasuk bila dijalankan di Vercel. Sediakan database serta migrasi/impor sebelum merilis kode yang membacanya. `.env` tidak diubah dan website tidak diterbitkan pada implementasi ini.

Pengujian terbaru menghasilkan 65 tes Laravel lulus dengan 2.860 asersi dan sembilan tes JavaScript lulus. Browser memeriksa 144 kombinasi tampilan, mencatat 68 klik, dan menghasilkan nol error aplikasi. Enam screenshot ditinjau. Log juga memuat 105 error dari skrip adblock360 yang disisipkan lingkungan serta 318 error jaringan, terutama pemblokiran proxy dan skenario kegagalan yang sengaja diuji. Tidak ada pesan WhatsApp dikirim. Delivery Gate manual beserta batas aksesibilitas, sumber, dan pengujian produksi dicatat dalam dokumen database artikel. Bagian riwayat di bawah mencatat hasil revisi sebelumnya.

## Status verifikasi saat ini

Revisi terbaru merapikan **foto, hierarki judul, spasi, Gallery dan footer** dengan palet/grid Compass serta font Instrument tetap. Hero lokal kini **1920×1280, 488.632 byte**; foto bab ketiga memakai sumber 1200×800. Delapan foto utama homepage berbeda, seluruh 15 foto Gallery tetap, dan grid tidak menyisakan sel kosong. CTA reservasi terlihat pada viewport pertama, termasuk 320×568, dengan ruang chat terpisah. **45 tes/1.650 asersi, 160 kombinasi browser, pemeriksaan sticky/fokus/fallback dan 46 klik lulus**; error aplikasi runner utama 0 dan pesan terkirim 0. Screenshot desktop/ponsel ditinjau. Beberapa foto jarak jauh lambat dimuat saat pembuatan screenshot; performa produksi belum diukur. Gate otomatis **OFF**, bukan PASS. Bukti dan batas verifikasi ada pada [perapian tampilan alami](docs/plans/natural-display-refinement.md).

### Riwayat sebelum perapian tampilan

Revisi terbaru memakai **palet dan grid Compass yang sama pada perangkat terang/gelap**: glacier `#F7F9FC`, slate `#0F172A`, dan cobalt `#0047AB`. Detail homepage menjadi tiga bab dengan foto sticky; layar kecil/reduced motion memakai layout statis. Pengantar menjadi teks editorial, dokumentasi/Gallery memakai grid 3/2 kolom dengan gap 6px, dan footer 4/2/1 kolom tanpa duplikasi alamat. Lima section, konten Bulih Bali, font Instrument, semua 15 foto Gallery, CTA reservasi dan satu chat tetap. **45 tes/1.644 asersi, 160 kombinasi browser, pemeriksaan sticky/fokus/fallback, serta 46 klik lulus**. Screenshot desktop/ponsel ditinjau; error aplikasi pada runner utama 0 dan pesan terkirim 0. Gate desain otomatis **OFF**, bukan PASS; bukti manual serta batasnya ada pada [palet, grid dan bab sticky Compass](docs/plans/compass-reference-layout.md).

### Riwayat sebelum penyamaan palet dan grid

Revisi 15 Desember 2026 menerapkan **layout editorial Compass**: hero rata kiri bawah, header homepage transparan lalu solid ketika scroll, narasi terpusat, bab teks/foto bergantian, mosaik dokumentasi, sudut kecil dan footer mengikuti tema. About, Contact, Donation dan Gallery memakai gaya bersama. Lima section reservasi, konten Bulih Bali, Instrument Serif, palet laut, tema otomatis, CTA WhatsApp dan satu chat tetap. Delapan foto homepage mempunyai sumber berbeda; foto detail yang terlalu mirip diganti, sementara Gallery tetap memuat seluruh 15 foto. **45 tes/1.624 asersi dan 120 kombinasi browser lulus**, dengan 40 klik tercatat, transisi header/fokus menu diuji, error aplikasi 0 dan pesan terkirim 0. Setelah penggantian foto terakhir, seluruh tes Laravel serta delapan pemeriksaan browser terfokus lulus. Screenshot desktop, ponsel dan halaman pendukung ditinjau. Gate desain otomatis **OFF**, bukan PASS; bukti Delivery Gate manual dan batasnya ada pada [layout editorial Compass](docs/plans/compass-editorial-layout.md). Status berikut merupakan riwayat sebelum revisi ini.

Revisi headline menggunakan **Instrument Serif bobot 400, gaya normal** untuk seluruh H1–H4, termasuk hero, kartu, langkah reservasi dan footer. Ukuran tiap tingkat tetap; body, navigasi, tombol dan label tetap memakai Sans. Aturan font yang bertentangan dihapus, tanpa font atau dependensi baru. **3 tes halaman/79 asersi dan 120 kombinasi browser lulus**, termasuk computed style seluruh heading, kontras, jarak chat dan 40 klik. Error aplikasi 0, pesan terkirim 0. Screenshot terbaru ditinjau pada 1440×900, 390×844 dan 320×568. Gate otomatis berstatus OFF; hasil manual dan batas pemeriksaannya ada pada [rencana tipografi](docs/plans/headline-typography.md). Hasil reservasi di bawah merupakan baseline sebelum revisi ini.

Revisi 14 Desember 2026 menerapkan landing page reservasi dengan komposisi yang terinspirasi fpmbali.com. Header sticky terpisah dari hero; font Instrument, palet laut, foto penyu lokal dan bayangan hijau tetap. Mulai 1024px, header menampilkan lima tautan, EN/ID dan CTA Reservasi tanpa hamburger. Di bawah 1024px, EN/ID tetap di header dan CTA Reservasi berada di bagian atas menu ponsel. Komponen tautan yang sama dipakai pada header/menu, hero dan penutup; jika WhatsApp tidak tersedia, label dan tujuan beralih ke Contact. Chat tetap satu. Tema mengikuti perangkat tanpa tombol atau preferensi manual. Galeri tetap menampilkan seluruh 15 foto sekali dengan alt, dimensi, tautan dan kredit sumber.

Donation menyediakan tautan email untuk membahas donasi, bukan pembayaran. Formulir Contact membuka draf di aplikasi email pengguna setelah validasi; pengguna meninjau dan mengirim sendiri. Situs tidak menyimpan atau otomatis mengirim formulir tersebut. Tautan kontak langsung tetap tersedia tanpa JavaScript.

Pengujian Laravel terbaru berhasil: **45 tes, 1.552 asersi**. Blade berhasil dikompilasi dan sintaks JavaScript valid. **120 kombinasi browser** pada lima halaman, kedua bahasa/tema perangkat dan lebar 320/390/768/1023/1024/1440px lulus: struktur lima section, CTA bersama, navigasi responsif, metadata gambar, font, kontras teks AA dan tanpa overflow. CTA header/menu/hero/penutup serta chat benar-benar diklik dengan koneksi keluar diblokir; tujuan WhatsApp benar dan **0 pesan dikirim**. Navigasi, bahasa, tautan detail/panduan/galeri, keyboard/Escape, gambar gagal, tanpa JavaScript, forced-colors dan perubahan tema langsung juga lulus; error JavaScript/konsol aplikasi **0**. Screenshot seluruh homepage ditinjau pada 1440×900, 390×844 dan 320×568. Chat yang menutupi pengantar pada ponsel pendek diperbaiki; matriks browser dan screenshot pendek diulang serta lulus. Rincian terbaru ada pada [landing page reservasi](docs/plans/reservation-landing-page.md). Pemeriksaan hero dan galeri sebelumnya tercatat pada dokumen revisi terkait.

Homepage kini menggunakan copy reservasi bilingual yang disetujui. Struktur konservasi lama, statistik dan daftar inisiatif homepage diganti dengan lima section bisnis; konten halaman pendukung tetap, termasuk ejaan sumber dan bagian terkait paus. Dokumentasi foto menjadi bukti kredibilitas; testimoni donasi tidak dipakai sebagai testimoni reservasi. Klaim sumber belum diverifikasi secara independen. Rute program dan permintaan kunjungan lama tetap berfungsi tanpa perubahan skema atau pengaturan pengumpulan; tidak ada data program baru ditambahkan. Policy gambar tetap membatasi host foto referensi secara spesifik. `.env` tidak diedit dan tidak ada situs diterbitkan. Rincian konten sebelumnya ada di [dokumen implementasi](docs/plans/conservation-content.md).

Hero memakai foto close-up `public/images/penyu.jpg`, dengan dimensi asli **736 × 416px**, memenuhi latar satu viewport menggunakan object-fit cover. Overlay laut gelap 72% menjaga teks terbaca; judul Instrument Serif ringan, pengantar bilingual dan dua tombol ditata rata kiri. Tombol utama membuka WhatsApp dan tombol detail menuju `#visit-details`; tidak ada pembayaran atau kalender ketersediaan otomatis. Hero boleh bertambah tinggi pada layar pendek. Foto `public/images/bulih-hero.avif` **980 × 653px** menjadi fallback jika sumber utama tidak valid; jika keduanya tidak valid, latar laut, teks dan aksi tetap tampil. Foto yang gagal di browser disembunyikan. Foto pantai **600 × 400px** dipakai pada penutup reservasi homepage dan banner donasi halaman lain. Font disimpan lokal dengan lisensi OFL; file kit motion tidak diedit. Reduced motion dan tanpa JavaScript tetap menampilkan konten. `.tools/` dan `.taste-skill/` diabaikan Git. Bagian tanggal 8–10 Desember di bawah adalah riwayat desain sebelumnya.

Audit desain 13 Desember berakhir **GATE: OPEN 38 (rounds used up)** dengan 5 waiver dan 16 WARN, terutama aturan tinggi layar/grid skill dan band statistik berbasis tipografi. Daftar tersebut tetap tersedia pada [audit UI](docs/plans/bulih-bali-ui-audit.md). Pemanggilan gate pada revisi reservasi menghasilkan **GATE: OFF (no build active)**; hasil ini bukan kelulusan baru dan tidak menghapus temuan lama. Delivery Gate antislop untuk cakupan perubahan terbaru beserta bukti browser tercatat dalam rencana reservasi. Pemeriksaan performa lokal sebelumnya menghasilkan 0 FAIL/5 WARN dan layout shift 0.000; ini bukan pengukuran performa produksi atau hasil pengukuran ulang revisi terbaru.

Revisi palet laut dan ikon chat sebelumnya dicatat pada [rencana palet laut](docs/plans/ocean-palette-photo-chat.md), dengan gate berstatus OFF karena audit telah ditutup. Instruksi global Codex kini mewajibkan pemeriksaan redundansi pada setiap rencana: gabungkan pengulangan tanpa nilai tambahan, gunakan kembali komponen/logika, dan jelaskan pengulangan yang diperlukan. Konten yang diminta pemilik tetap dipertahankan. Tidak ada perubahan `.env`, pembayaran, pengiriman pesan atau penerbitan website.

## Verifikasi sebelumnya (8–10 Desember 2026)

Redesign putih/charcoal terakhir telah dibatalkan atas permintaan pemilik. Kode kembali ke tata letak sebelumnya: hero/banner foto selebar layar dengan overlay hijau, navigasi di atas hero, kartu editorial dan footer hijau. Tema terang/gelap serta perilaku sebelumnya dikembalikan. Latar halaman pada mode terang tetap putih `#FFFFFF`; foto pengguna, hamburger tanpa teks terlihat dan tombol WhatsApp tetap ada.

Dependensi dan konfigurasi lokal diverifikasi pada 2026-12-08; pembaruan tata letak diverifikasi pada 2026-12-09 menggunakan PHP portable 8.4.28 yang telah disetujui:

- Composer memasang 104 paket, termasuk Laravel 13.45.0, dan membuat [composer.lock](composer.lock).
- Pemeriksaan persyaratan platform Composer berhasil; ekstensi PHP yang diperlukan serta PDO MySQL/SQLite sudah aktif.
- Pengujian ulang Laravel setelah pemulihan tata letak dan perubahan bahasa utama ke Inggris berhasil: **31 tes, 676 asersi**, menggunakan database SQLite terisolasi dan transport email khusus pengujian. Pengujian foto, navigasi, WhatsApp dan alur permintaan tetap berhasil; dua tes yang hanya berlaku untuk redesign yang dibatalkan telah dihapus.
- Tampilan Blade berhasil dikompilasi; daftar rute khusus aplikasi menampilkan 11 rute.
- Audit dependensi berdasarkan lockfile Composer tidak menemukan laporan kerentanan atau paket yang sudah tidak dipelihara. Percobaan pertama mengalami peringatan batas waktu koneksi/cache Packagist; percobaan ulang selesai tanpa peringatan.
- Pemeriksaan sintaks kode sumber serta kesesuaian key dan placeholder terjemahan Bahasa Inggris/Bahasa Indonesia berhasil: 190 key antarmuka dan 13 key validasi.

Konfigurasi lokal telah diperbaiki: kunci aplikasi dibuat, database SQLite persisten disiapkan, dan kedua migrasi aplikasi berhasil dijalankan. Verifikasi HTTP pada server 8080 berhasil: `/` mengarahkan ke `/en`, halaman `/id` dan `/en` serta aset CSS/JavaScript mengembalikan HTTP 200, dan tidak ada entri kesalahan Laravel baru selama pemeriksaan. Halaman permintaan kunjungan juga berhasil dimuat dengan pengumpulan data tetap nonaktif.

Tata letak sebelumnya dikembalikan: hero foto selebar layar, judul sans-serif ringan, pengantar editorial, kartu program, navigasi ringkas, banner foto dan footer hijau. Pemeriksaan Chrome terisolasi berhasil untuk kedua bahasa, kedua tema dan lebar 320/390/768/1440px. Tombol tema kembali bekerja dua arah; penyimpanan preferensi `penyu.theme` tetap dijaga agar kegagalan storage tidak menghambat halaman. Menu, Enter/Space/Tab/Shift+Tab/Escape, pemulihan fokus, skip link, pergantian bahasa, tautan header/hero/banner/footer, filter katalog dan navigasi tanpa JavaScript telah diuji. Error skrip ad-block browser dicatat terpisah; error JavaScript/konsol aplikasi 0. Pemeriksaan viewport pendek dan reflow setara zoom 200% berhasil.

Dua foto pengguna tetap terpasang tanpa perubahan file: penyu sebagai latar hero dan pantai sebagai latar banner sebelum footer, dengan overlay hijau untuk keterbacaan teks. Seluruh 16 kombinasi bahasa/tema/lebar lolos pemeriksaan tata letak, decoding gambar dan dimensi asli. Screenshot desktop/ponsel hasil pemulihan telah diperiksa. Kedua halaman kembali mengembalikan HTTP 200; URL CSS/JavaScript memakai bentuk semula tanpa versi tambahan. Hash kedua foto kembali cocok dengan sumber asli. Tidak ada data contoh ditambahkan atau operasi database dilakukan selama pemulihan.

### Navigasi dan WhatsApp

- Hamburger tetap menjadi kontrol paling kanan di header, berukuran 44 × 44px. Teks menu hanya tersedia untuk pembaca layar, tidak terlihat di halaman. Menu native tetap mendukung keyboard, Escape, pemulihan fokus dan penggunaan tanpa JavaScript.
- Tombol chat WhatsApp berukuran 56 × 56px mengambang di kanan bawah pada halaman yang memakai layout bersama. Posisi memperhitungkan safe-area, dengan warna hijau layanan WhatsApp sebagai aksen kecil, fokus yang terlihat dan tanpa animasi berulang. Layar ponsel pendek memiliki ruang di samping tombol hero agar tidak bertumpuk.
- Nomor resmi yang diberikan pemilik sudah diatur pada `.env` lokal melalui `PENYU_WHATSAPP_NUMBER`. `.env.example` tetap berisi key kosong, bukan nomor contoh. Formatnya 8–15 digit internasional dengan kode negara, tanpa `+`, spasi atau tanda baca; digit pertama bukan nol.
- Konfigurasi menghasilkan `https://wa.me/{nomor}` hanya jika format valid. Key kosong atau tidak valid menyembunyikan tombol, bukan membuat tautan mati. Halaman kontak juga mengenali WhatsApp ketika kontak lain belum dipublikasikan.
- Chat terbuka di tab baru hanya setelah diklik, dengan `noopener noreferrer` dan label aksesibel sesuai bahasa. Tidak ada pesan otomatis, isi formulir dalam URL, SDK/widget eksternal atau perubahan pada pengumpulan permintaan.
- Pemeriksaan Chrome mencakup 16 kombinasi bahasa/tema/lebar, viewport pendek 390×600/320×568, reflow setara zoom 200%, keyboard, tautan chat native dan tanpa JavaScript. Outbound diblokir oleh proxy lokal selama tes: tab baru/destinasi diverifikasi tanpa membuka layanan WhatsApp atau mengirim pesan.
- Browser pengujian menyisipkan skrip ad-block yang tidak ada dalam sumber aplikasi. Error proxy dan promise ditelusuri ke sumber skrip tersebut dan dicatat terpisah; pemeriksaan akhir menemukan **0 error JavaScript/konsol aplikasi**, bukan mengklaim browser bebas dari semua error. Ketersediaan akun dan pengiriman chat nyata belum diverifikasi.

### Konfigurasi foto

Empat nilai berikut sudah diatur pada konfigurasi lokal dan tersedia di [.env.example](.env.example):

```dotenv
PENYU_HERO_IMAGE=images/penyu.jpg
PENYU_BANNER_IMAGE=images/pantai-nuse-dua.webp
PENYU_HERO_ALT_EN="Sea turtle swimming underwater"
PENYU_HERO_ALT_ID="Penyu berenang di bawah air"
```

- **Hero:** [penyu.jpg](public/images/penyu.jpg), 736 × 416 piksel, rasio asli 23:13 (mendekati 16:9). Dimuat eager dengan prioritas tinggi dan deskripsi sesuai bahasa halaman.
- **Banner:** [pantai-nuse-dua.webp](public/images/pantai-nuse-dua.webp), 600 × 400 piksel, rasio asli 3:2. Sumber terpisah dari hero, dimuat lazy dengan alt kosong karena bersifat dekoratif.
- Dimensi HTML mengikuti metadata file. Hero/banner memakai `object-fit: cover`: proporsi gambar dipertahankan, bagian tepi dapat terpotong sesuai layar tanpa peregangan. Titik fokus hero pada ponsel adalah 67% 50%; pantai 65% 80%. Overlay hijau menjaga teks terbaca; file sumber tidak diubah.
- Foto yang hilang/tidak valid memakai fallback latar hijau secara independen. Banner tidak memakai ulang foto hero. Kedua alt hero harus tersedia sebelum foto hero ditampilkan.
- Hash SHA-256 kedua foto cocok dengan file asli sebelum integrasi. Tidak ada resize, rename, crop permanen, foto buatan atau peningkatan resolusi. Resolusi sumber kecil untuk layar desktop besar, sehingga pembesaran dapat terlihat lebih lembut; gunakan sumber beresolusi lebih tinggi jika membutuhkan detail lebih tajam.

Pemeriksaan kartu dengan program nyata masih menunggu data yang disetujui. Konfirmasi bahasa pada formulir yang belum dikirim belum diuji di browser karena pengumpulan permintaan tetap nonaktif; logika formulir dipertahankan dan pengujian backend tetap berhasil. Hak publikasi foto belum diverifikasi secara independen. Integrasi SMTP nyata, pengukuran performa lapangan dan verifikasi produksi belum dilakukan. Tidak ada pesan nyata yang dikirim atau website yang diterbitkan ke publik.

## Lingkungan eksekusi

Laravel 13 memerlukan PHP 8.3 atau lebih baru. PHP 8.2.12 bawaan XAMPP tidak kompatibel dan tidak diubah. Arsip resmi PHP portable 8.4.28 berada di folder [.tools](.tools/) yang diabaikan oleh Git. Nilai SHA-256 yang dipublikasikan telah diverifikasi, dan PHP tersebut kini dapat dijalankan. PATH sistem tidak diubah. Lihat [requirements.txt](requirements.txt).

### Riwayat konfigurasi lokal sebelum Docker

Bagian ini mencatat konfigurasi SQLite dan PHP portable sebelum perpindahan ke Docker. Untuk menjalankan website saat ini, gunakan bagian **Admin artikel dan Docker** di atas. Database MySQL dan environment Docker sudah disiapkan, sehingga langkah historis berikut tidak perlu diulang untuk instalasi ini.

Buka **Terminal → New Terminal** di VS Code, pilih **PowerShell**, lalu masuk ke folder proyek:

```powershell
cd "C:\Users\dewam\Dokumen\Project AI and Website\Website-Penyu"
$php = ".\.tools\php84\php.exe"
if (-not (Test-Path ".env")) { Copy-Item ".env.example" ".env" }
```

Dependensi sudah terpasang. Pastikan pengaturan [.env](.env) menggunakan database SQLite lokal, bukan database produksi:

```dotenv
APP_ENV=local
APP_URL=http://127.0.0.1:8080
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
SESSION_SECURE_COOKIE=false
```

Simpan [.env](.env). Jika ada cache konfigurasi dari pengaturan sebelumnya, bersihkan:

```powershell
& $php artisan config:clear
```

**Hanya jika `APP_KEY` masih kosong**, jalankan perintah berikut. Jangan mengganti kunci aplikasi yang sudah digunakan:

```powershell
& $php artisan key:generate
```

Buat file database hanya jika belum ada, lalu jalankan migrasi lokal:

```powershell
if (-not (Test-Path "database/database.sqlite")) { New-Item -ItemType File "database/database.sqlite" }
& $php artisan migrate --no-interaction
```

Jangan menggunakan `migrate:fresh` atau mereset database yang sudah berisi data. Jangan menjalankan migrasi pada database yang sudah ada sebelum memverifikasi targetnya. SQLite lokal digunakan untuk pengembangan terisolasi; konfigurasi produksi ditujukan untuk MySQL.

### Riwayat server PHP sebelum Docker

Server PHP portable pernah digunakan untuk pemeriksaan lokal sebelum Docker. Port 8080 sekarang dikelola container aplikasi. Instruksi menjalankan server PHP kedua di port tersebut sudah dihapus untuk mencegah benturan.

Website Indonesia tersedia di `http://127.0.0.1:8080/id`, website Inggris di `http://127.0.0.1:8080/en`, dan admin di `http://127.0.0.1:8080/admin`. Pengujian Docker dengan database serta storage terpisah dijelaskan dalam [dokumen admin artikel](docs/plans/admin-articles-click-analytics.md).

### Jika muncul HTTP 500

HTTP 500 berarti aplikasi mengalami kesalahan di sisi server. Pada pemeriksaan 2026-12-08, [log Laravel](storage/logs/laravel.log) mencatat `No application encryption key has been specified.` karena `APP_KEY` kosong. File database SQLite lokal juga belum ada. Keduanya telah diperbaiki melalui konfigurasi awal di atas.

Jika terjadi kesalahan baru, periksa entri terbaru pada log. Jangan mengganti kunci yang sudah valid, mereset database, atau mengaktifkan pengiriman email hanya untuk melewati kesalahan. Pengujian otomatis menggunakan database terisolasi, sehingga hasil tes yang berhasil tidak menggantikan konfigurasi awal database lokal.

## Struktur folder MVC

- [app/Models](app/Models/): konten `Experience` yang telah disetujui dan data `Inquiry` yang bersifat privat.
- [app/Http/Controllers](app/Http/Controllers/): halaman publik, katalog, serta pengiriman permintaan kunjungan dan bukti penerimaannya.
- [app/Http/Requests](app/Http/Requests/): validasi di sisi server.
- [resources/views](resources/views/): tata letak, komponen, halaman bilingual, dan tampilan email.
- [lang/en](lang/en/) dan [lang/id](lang/id/): terjemahan antarmuka dan pesan validasi.
- [app/Actions/SendInquiryNotification.php](app/Actions/SendInquiryNotification.php): satu operasi notifikasi bersama untuk pengiriman melalui HTTP dan percobaan ulang.
- [database/migrations](database/migrations/): hanya skema database, tanpa pengisian data program fiktif.
- [tests](tests/): pengujian database dan email secara terisolasi; tidak menggunakan penerima email nyata.

## Aktivasi produksi

Sediakan kebijakan berupa teks biasa yang telah disetujui pemilik di [resources/content/privacy.en.txt](resources/content/privacy.en.txt), [privacy.id.txt](resources/content/privacy.id.txt), [terms.en.txt](resources/content/terms.en.txt), dan [terms.id.txt](resources/content/terms.id.txt). Tidak ada teks hukum yang dibuat-buat atau disertakan. Bersihkan atau bangun ulang konfigurasi Laravel setelah mengubah file tersebut. Teks kebijakan ditampilkan dengan escaping; kedua terjemahan kebijakan privasi harus tersedia sebelum pengumpulan data diaktifkan.

Secara bawaan, permintaan kunjungan dinonaktifkan sampai pemilik menyetujui kebijakan privasi, versi kebijakan, dan periode retensi. Siapkan konfigurasi operasional yang telah diverifikasi sebelum mengaktifkan pengumpulan data. Notifikasi operator dinonaktifkan secara terpisah sampai tersedia kotak masuk nyata yang telah disetujui serta identitas pengirim dan transport SMTP.

Aktifkan `PENYU_RETENTION_ENFORCEMENT_ENABLED` hanya setelah menyetujui periode retensi yang dikonfigurasi dan kebijakan pencadangan. Perintah terjadwal `inquiries:purge-expired --force` menghapus data permintaan kunjungan yang melewati masa retensi setiap hari ketika pengaturan ini dan persetujuan privasi diaktifkan. Tanpa `--force`, perintah hanya melaporkan jumlah data. Penghapusan dan retensi cadangan memerlukan proses operator terpisah.

Permintaan kunjungan yang tersimpan bukanlah pemesanan. Status notifikasi `accepted` berarti transport email menerima pesan, bukan berarti pesan telah sampai ke kotak masuk. Bukti penerimaan privat memerlukan otorisasi sesi dan tidak menampilkan data kontak pelanggan. Kegagalan notifikasi tidak membatalkan permintaan kunjungan yang sudah tersimpan.

Jalankan `php artisan inquiries:retry-notifications --limit=20` dengan interpreter PHP yang kompatibel untuk mencoba ulang notifikasi yang sudah waktunya dikirim. Daftarkan penjadwal Laravel pada server tempat aplikasi dijalankan dan pantau notifikasi yang gagal atau mencapai batas percobaan. Percobaan ulang SMTP dapat menghasilkan email duplikat; referensi permintaan yang tetap memungkinkan operator mengenali duplikasi. Jangan menjanjikan pengiriman email tepat satu kali.

Jalankan `php artisan penyu:check-release` sebelum rilis. Keberhasilan pemeriksaan konfigurasi tidak menggantikan persetujuan pemilik atas program nyata, perizinan, aturan kesejahteraan satwa, teks kebijakan, lisensi media, prosedur pencadangan/retensi, dan proses penanganan oleh operator. Penerbitan website ke publik dan pengiriman pesan nyata tetap memerlukan izin eksplisit.

## Persyaratan desain dan bisnis

Lihat [audit dan revisi UI](docs/plans/bulih-bali-ui-audit.md), [implementasi konten](docs/plans/conservation-content.md), dan [admin artikel](docs/plans/admin-articles-click-analytics.md) untuk cakupan terbaru. Nama publik website adalah Bulih Bali. Pengaturan Penyu lama tetap digunakan oleh fitur katalog/inquiry. Admin hanya mengelola artikel dan analisis klik. Gateway pembayaran, inventaris waktu nyata, dan akun pelanggan belum dibuat.
