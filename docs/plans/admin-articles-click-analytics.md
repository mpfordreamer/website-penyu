# Admin artikel dan analisis klik dengan Docker

Dokumen implementasi Bulih Bali, 21 Desember 2026.

## 1. Ringkasan dan tujuan

Sediakan pengelolaan artikel di `http://127.0.0.1:8080/admin` dan laporan klik reservasi. Backend Laravel dan database MySQL berjalan melalui Docker. Website publik mempertahankan konten, URL, palet Compass, font Instrument, dan susunan halaman sebelumnya.

Kriteria penerimaan mencakup login satu admin, tambah dan edit artikel, pratinjau privat, upload foto, penerbitan per bahasa, pemindahan ke Sampah, pemulihan, serta laporan klik berdasarkan data tersimpan. Data yang sudah ada dan volume Docker tidak boleh direset.

## 2. Analisis dan desain teknis

### Temuan repository dan pendekatan

- Laravel 13 sudah menyediakan autentikasi sesi, hashing password, validasi, CSRF, transaksi, dan pembatasan percobaan. Komponen bawaan tersebut dipakai untuk guard `admin`. Better Auth ditujukan untuk aplikasi TypeScript dan tidak dipasang ke backend PHP ini.
- Artikel sudah memakai `Article`, `ArticleTranslation`, importer JSON, dan halaman publik bersama. Admin memakai model dan validasi publikasi yang sama. Kesetaraan JSON diperbaiki agar pengurutan key oleh MySQL tidak dianggap sebagai perubahan konten.
- Database SQLite sumber berisi tiga artikel dan enam terjemahan. Tabel pengalaman dan permintaan kunjungan kosong. Cadangan konsisten dibuat sebelum transfer dan isi setiap record dibandingkan setelah transfer.
- UI admin mengikuti palet putih dingin, slate, dan cobalt dari landing page. Instrument Serif digunakan untuk headline dan Instrument Sans untuk formulir. Daftar editorial menampilkan judul, penulis, perubahan terakhir, dan status kedua bahasa.
- Navigasi admin hanya menyediakan Artikel, Analisis klik, Lihat website, dan Keluar. Chat mengambang, CTA reservasi, serta footer pemasaran tidak ditambahkan ke admin.
- Arah desain menggunakan ENERGY 2, RHYTHM 2, dan MOTION 1. Headline editorial menjadi fokus, ruang memisahkan daftar dan metadata, dan cobalt digunakan pada tindakan utama. Formulir dibuat lebih padat dibandingkan landing page agar penulisan artikel tetap praktis.

### Tabel `articles`

| Kolom | Tipe | Fungsi dan aturan |
| --- | --- | --- |
| `id` | BIGINT | Identitas artikel |
| `slug` | VARCHAR 255, unik | URL bersama yang tetap setelah artikel dibuat |
| `writer_name` | VARCHAR 255, nullable | Nama penulis, wajib pada editor dan penerbitan |
| `writer_type` | VARCHAR 20, nullable | `Person` atau `Organization` |
| `image_index` | SMALLINT, nullable | Pilihan foto dari galeri yang sudah tersedia |
| `image_path` | VARCHAR 255, nullable | Nama acak foto upload dalam volume storage |
| `image_mime` | VARCHAR 30, nullable | MIME foto yang telah diproses |
| `image_width`, `image_height` | INTEGER, nullable | Dimensi untuk tampilan tanpa pergeseran layout |
| `image_alt_en`, `image_alt_id` | VARCHAR 500, nullable | Deskripsi foto sesuai bahasa yang diterbitkan |
| `created_at`, `updated_at` | TIMESTAMP, nullable | Tanggal pembuatan record dan perubahan terakhir |
| `deleted_at` | TIMESTAMP, nullable | Tanggal pemindahan ke Sampah |

### Tabel `article_translations`

| Kolom | Tipe | Fungsi dan aturan |
| --- | --- | --- |
| `id` | BIGINT | Identitas versi bahasa |
| `article_id` | BIGINT, foreign key | Hubungan dengan artikel |
| `locale` | VARCHAR 2 | `en` atau `id`, unik untuk setiap artikel |
| `topic` | VARCHAR 100 | Topik artikel |
| `title` | VARCHAR 255 | Headline yang tampil |
| `summary` | TEXT | Ringkasan artikel |
| `meta_title` | VARCHAR 255 | Judul SEO |
| `meta_description` | TEXT | Deskripsi SEO |
| `sections` | JSON | Bagian berisi heading dan paragraf teks biasa |
| `sources` | JSON, nullable | Nama sumber dan URL HTTP atau HTTPS |
| `status` | VARCHAR 20 | `draft` atau `published` |
| `reviewed_at` | TIMESTAMP, nullable | Tanggal tinjauan manusia |
| `published_at` | TIMESTAMP, nullable | Tanggal publikasi yang diketahui |
| `content_updated_at` | TIMESTAMP, nullable | Tanggal perubahan isi yang benar-benar terjadi |
| `created_at`, `updated_at` | TIMESTAMP, nullable | Tanggal record versi bahasa |

Tanggal publikasi asli artikel lama tetap kosong karena belum diketahui. Tanggal tersebut tidak diganti dengan tanggal migrasi. Penerbitan awal artikel baru mencatat waktu persetujuan dan publikasi. Edit setelah terbit mempertahankan tanggal publikasi awal.

### Tabel autentikasi dan analitik

| Tabel | Kolom utama | Fungsi |
| --- | --- | --- |
| `admins` | `id`, `username`, `password`, `created_at`, `updated_at` | Satu akun dengan username unik dan password tersimpan sebagai hash |
| `sessions` | `id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity` | Sesi Laravel dengan payload terenkripsi, cookie HttpOnly dan SameSite Lax |
| `cache` | `key`, `value`, `expiration` | Cache bersama dan pembatasan percobaan login |
| `cache_locks` | `key`, `owner`, `expiration` | Lock cache Laravel |
| `page_views` | UUID `id`, `path` VARCHAR 1024, `locale`, `created_at` | Tampilan satu halaman dan tanggal penerimaan server |
| `click_events` | UUID `id`, `page_view_id`, `action`, `placement`, `created_at` | Klik CTA yang terkait dengan tampilan halaman |

Tabel analitik tidak menyimpan IP mentah, user agent, query URL, kontak pengunjung, atau identitas pengunjung lintas halaman. Metadata sesi Laravel tetap merupakan data terpisah dari tabel analitik.

### API dan aturan operasional

| Rute atau perintah | Kegunaan |
| --- | --- |
| `GET /admin/login`, `POST /admin/login` | Form login dan autentikasi username/password |
| `POST /admin/logout` | Mengakhiri sesi dan mengganti token CSRF |
| `GET /admin` | Daftar artikel, pencarian, dan pilihan Sampah |
| `GET /admin/articles/create`, `POST /admin/articles` | Menulis artikel baru sebagai draf atau menerbitkannya setelah konfirmasi |
| `GET /admin/articles/{article}/edit`, `PUT /admin/articles/{article}` | Edit bahasa dan metadata bersama |
| `GET /admin/articles/{article}/preview/{locale}` | Pratinjau konten tersimpan dengan autentikasi |
| `GET /admin/articles/{article}/delete`, `DELETE /admin/articles/{article}` | Konfirmasi dan pemindahan ke Sampah |
| `POST /admin/articles/{article}/restore` | Mengembalikan artikel dengan status sebelumnya |
| `GET /admin/analytics` | Laporan berdasarkan tanggal dan bahasa |
| `GET /article-images/{article}/{file}` | Foto upload yang cocok dengan record, tersedia untuk artikel publik atau admin |
| `POST /analytics/events` | JSON stateless dengan Origin, konteks halaman terenkripsi, UUID, action, dan placement |
| `admin:create {username}` | Membuat satu admin menggunakan prompt password tersembunyi |
| `analytics:prune` | Menghapus tampilan di luar retensi, dengan penghapusan klik terkait melalui foreign key |

Artikel terbit memerlukan konfirmasi manusia saat diubah. Fingerprint dan lock transaksi menolak penyimpanan dari formulir yang sudah tertinggal. Upload menerima JPEG, PNG, dan WebP sampai 5 MB dan 20 megapiksel. Foto diproses ulang melalui GD, orientasi EXIF diperbaiki, metadata dibuang, dan sisi terpanjang dibatasi 2400 piksel. Alt dan keberadaan foto diperiksa sebelum publikasi melalui admin maupun CLI.

### Definisi pengukuran

Action yang diterima adalah `page_view`, `reservation_clicked`, dan `whatsapp_clicked`. Penempatan mencakup header desktop, menu ponsel, hero, penutup, artikel, chat mengambang, dan Contact.

Setiap pemuatan halaman mendapat UUID baru di memori browser. Pengiriman ulang UUID yang sama tidak menambah record. Klik yang tiba sebelum event tampilan tetap membuat satu tampilan yang sesuai. Konteks halaman terenkripsi berlaku 24 jam. Halaman admin dan tampilan publik dari admin yang sedang login tidak mengeluarkan konteks pelacakan.

Laporan bawaan memakai tujuh hari lengkap yang berakhir kemarin dalam WITA. Rentang maksimum berada dalam 90 hari terakhir. Timestamp disimpan dalam UTC dan batas laporan dikonversi dari WITA. Rasio dihitung sebagai jumlah tampilan dengan sedikitnya satu klik dibagi seluruh tampilan dalam jendela yang sama. Banyak klik dari satu tampilan tidak menggandakan pembilang. Jumlah per penempatan tersedia, sedangkan rasio per tombol belum tersedia karena impresi tombol tidak diukur.

Klik WhatsApp menunjukkan minat menghubungi tim. Reservasi yang dikonfirmasi, pendapatan, identitas pengunjung unik, dan atribusi iklan tidak diukur oleh fitur ini.

## 3. Perubahan yang diimplementasikan

| Komponen atau file | Perubahan |
| --- | --- |
| `Dockerfile`, `compose.yaml`, `.dockerignore`, `.env.docker.example`, `docker/` | PHP 8.4 dan Apache, MySQL 8.4, scheduler, port loopback 8080, volume data dan foto |
| `database/migrations/2026_12_21_000002_create_admin_and_analytics_tables.php` | Admin, sesi, cache, analitik, Sampah, dan metadata upload |
| `database/migrations/2026_12_21_000003_expand_analytics_page_paths.php` | Dukungan URL artikel panjang dalam laporan |
| `app/Models/Admin.php`, `Article.php`, `ArticleTranslation.php` | Guard admin, soft delete, foto upload, dan kesetaraan konten JSON pada MySQL |
| `app/Http/Controllers/Admin/` | Login, artikel, preview, Sampah, restore, foto, dan laporan |
| `app/Services/ArticleEditor.php`, `ArticlePhoto.php` | Validasi, transaksi, deteksi konflik, dan pemrosesan foto |
| `app/Support/Analytics.php`, `AnalyticsEventController.php`, `config/analytics.php` | Konteks pelacakan, validasi event, dan retensi |
| `app/Console/Commands/CreateAdmin.php`, `PruneAnalytics.php`, `PublishArticle.php`, `routes/console.php` | Akun lokal, retensi terjadwal, dan validasi publikasi bersama |
| `config/auth.php`, `cache.php`, `filesystems.php`, `bootstrap/app.php`, middleware, `routes/web.php`, `routes/api.php` | Otorisasi, storage privat, batas request, noindex, dan rute |
| `resources/views/layouts/admin.blade.php`, `resources/views/admin/`, `public/css/admin.css`, `public/js/admin.js` | Antarmuka admin responsif berbahasa Indonesia |
| Layout publik, komponen reservasi, homepage, artikel, Contact, `public/js/analytics.js` | Atribut pelacakan pada CTA yang sudah ada |
| `public/js/image-fallback.js`, kedua layout, `public/js/penyu.js` | Satu handler fallback foto yang digunakan publik dan preview |
| `lang/en/validation.php`, `lang/id/validation.php` | Pesan validasi dan nama field konsisten pada kedua bahasa |
| `tests/Feature/AdminArticlesTest.php`, `AnalyticsTest.php`, `ArticleDatabaseTest.php`, `tests/TestCase.php`, `tests/JavaScript/AnalyticsTest.cjs` | Pengujian fitur dan pembatas database pengujian |
| `README.md`, `.gitignore` | Dokumentasi Docker dan pengabaian kredensial, database, upload, dan hasil pengujian lokal |

Komponen reservasi lama digunakan kembali. Pelacakan tidak menambah tombol kedua. Header dan navigasi bahasa tetap muncul pada layar admin yang memerlukannya. Pengulangan tersebut menyediakan navigasi konsisten. Handler foto dan validasi kesiapan publikasi digabung agar tidak ada perilaku berbeda antara pemanggil.

## 4. Tahapan implementasi

1. Inspeksi dan pemilihan desain diselesaikan dengan Antislop `during`, Ponytail `full`, dan skill UI, kode, copywriting, audit, desain, serta prinsip autentikasi.
2. Docker dan tabel tambahan dibuat. SQLite dicadangkan dan data dipindahkan dengan transaksi serta perbandingan record.
3. Admin dan upload diimplementasikan. Akun `balibulihpenyu` dibuat menggunakan password yang diberikan pengguna melalui prompt tersembunyi.
4. Pelacakan ditambahkan pada CTA lama dan laporan dihubungkan ke database. Scheduler menjalankan retensi.
5. Pengujian otomatis dan browser dijalankan pada database terpisah. Masalah konfirmasi kosong, label bagian dinamis, JSON MySQL, akses foto draf, tanggal perubahan, dan port server lama diperbaiki.
6. Container dibuat ulang dengan volume tetap. Data artikel dan storage diverifikasi kembali. Dokumentasi diperbarui tanpa deployment atau commit Git.

## 5. Pengujian dan verifikasi

### Pemeriksaan yang telah selesai

| Pemeriksaan | Hasil dan bukti |
| --- | --- |
| Suite lengkap di Docker, SQLite dalam memori | 80 tes, 3.055 asersi lulus |
| Admin, analitik, dan artikel pada MySQL terpisah | 29 tes, 369 asersi lulus pada `bulih_admin_test` |
| JavaScript pelacakan | Asersi UUID, pengiriman stateless, visibilitas, dan klik tepercaya lulus |
| JavaScript animasi yang sudah ada | Sembilan tes lulus |
| Browser admin | 16 tampilan pada 1440, 1024, 768, dan 390 piksel, 19 klik, nol exception aplikasi |
| Laporan berisi data uji dan keyboard | Empat tampilan tambahan, tiga klik, filter Indonesia, Tab, dan outline fokus 3 piksel lulus |
| Event klik browser | Dua tampilan dan dua klik tersimpan dalam database uji, tanpa pengiriman pesan WhatsApp |
| Login akun sebenarnya | Login, tampilan tiga artikel, dan logout berhasil pada Docker port 8080 |
| Transfer dan persistensi | Tiga artikel dan enam terjemahan cocok dengan sumber setelah container aplikasi, scheduler, dan database dibuat ulang |
| Storage foto | File pemeriksaan bertahan setelah pembuatan ulang container, lalu dibersihkan |
| Cadangan MySQL | Dump dipulihkan ke `bulih_backup_test`, tiga artikel, enam terjemahan, satu akun, dan konten dibandingkan |
| Kontras palet admin | Muted/page 4,51, muted/putih 4,76, putih/cobalt 8,44, slate/page 16,93 |

Screenshot daftar desktop, editor ponsel, login ponsel, dan laporan digunakan untuk pemeriksaan visual. Bukti lokal tersedia dalam `.tools/docker-transfer/` yang diabaikan Git. Data browser dan laporan terisi adalah fixture pada database pengujian. Data tersebut tidak dimasukkan ke laporan website sebenarnya.

Perintah pengujian lengkap memakai override lingkungan yang eksplisit agar `RefreshDatabase` tidak menyentuh MySQL website.

```powershell
docker compose --env-file .env.docker run --rm -v "${PWD}/tests:/var/www/html/tests:ro" -v bulih-bali_test_storage:/var/www/html/storage -e APP_ENV=testing -e DB_CONNECTION=sqlite -e DB_DATABASE=:memory: -e CACHE_STORE=array -e SESSION_DRIVER=array -e LOG_CHANNEL=null app php vendor/bin/phpunit
node tests/JavaScript/AnalyticsTest.cjs
node tests/JavaScript/SectionRevealTest.cjs
```

Folder `tests/` tetap tersedia secara lokal dan diabaikan Git serta build Docker. Perintah pengujian memasangnya secara read-only ketika diperlukan. Volume `bulih-bali_test_storage` memisahkan file cache dan foto pengujian dari storage website. Clone repository baru tidak menyertakan folder tes tersebut.

### Delivery Gate Antislop untuk perubahan admin

| Aturan | Status | Bukti |
| --- | --- | --- |
| R-02 | PASS | Copy baru tidak menggunakan em dash dekoratif |
| R-03 | PASS | Empat lebar browser tanpa overflow dan target interaksi minimal 44 piksel |
| R-17 | PASS | Laporan membaca record database, keadaan kosong tidak mengarang angka |
| R-18 | PASS | Tidak ada testimoni baru dalam admin |
| R-23 | PASS | Logo, font, dan foto memakai aset serta arah yang sudah disetujui |
| R-24 | PASS | Navigasi menuju rute artikel, laporan, website, dan logout yang tersedia |
| R-25 | PASS | Empat pasangan warna admin dihitung dan melampaui rasio 4,5 |
| R-26 | PASS | Login, editor, bagian dinamis, publish, search, trash, restore, filter, dan logout diuji |
| R-27 | PASS | Daftar kosong, laporan kosong, validasi gagal, status menyimpan, dan foto gagal tersedia |
| R-28 | PASS | Tidak menambah FAQ generik |
| R-32 | PASS | Tab dan indikator fokus diperiksa di Chrome |
| R-33 | PASS | Perubahan ditulis pada file sumber, tidak ada skrip runtime yang menulis ulang UI |
| R-34 | PASS | Palet terang tetap mengikuti keputusan pengguna, tidak ada tombol tema baru |
| R-35 | PASS | Image dibangun, aplikasi dijalankan, dan interaksi dicatat melalui browser serta tes HTTP |
| R-36 | PASS | Tidak mengklaim konfirmasi reservasi atau hasil performa produksi |
| R-37 | PASS | Arah Compass dan tipografi Instrument ditetapkan sebelum UI admin dibuat |
| R-38 | PASS | Laporan website tidak berisi fixture atau aktivitas rekaan |
| R-39 | PASS | Dokumen memiliki bahasa, title, landmark, label, kontrol native, dan fokus terlihat |
| R-40 | PASS | Foto memakai dimensi, skrip admin defer, dan tidak ada angka performa yang dikarang |
| R-01, R-04, R-07, R-08, R-09 | PASS | Tidak menambah gradient, ikon dekoratif, background grid, panah, atau badge pemasaran |
| R-06 | PASS | Serif mempertahankan identitas headline landing page, Sans menjaga formulir terbaca |
| R-10, R-12, R-13 | PASS | Tidak ada glass, glow, atau bayangan besar pada komponen admin |
| R-14 | PASS | Daftar memakai baris editorial sesuai metadata artikel |
| R-19 | PASS | MOTION 1, tanpa animasi berulang atau transisi halaman baru |
| Liveliness, dials dan kesesuaian | PASS | ENERGY 2, RHYTHM 2, MOTION 1, sesuai komposisi daftar dan editor |
| Liveliness, fokus dan ruang | PASS | Headline dan aksi utama memimpin layar, metadata dan formulir dipisahkan dengan ruang |
| Liveliness, aksen dan motif | PASS | Cobalt pada tindakan utama, headline Instrument dan tepi editorial berulang |
| Liveliness, Design Read | PASS | Palet, tipografi, kepadatan admin, dan navigasi ditetapkan dalam pendekatan desain |
| C-1, C-2, C-3 | PASS | Komponen mendukung menulis artikel atau memeriksa klik, tanpa panel dekoratif tambahan |
| C-4, C-5 | PASS | Keadaan kosong dan gagal diuji, angka berasal dari database |
| R-05, R-11, R-15, R-16 | PASS | Komposisi mengikuti pekerjaan tiap layar, radius kecil, CTA spesifik, tanpa buzzword baru |
| R-20, R-21, R-29, R-30, R-31 | PASS | Identitas visual mengikuti website milik pengguna, dengan alasan tertulis untuk setiap keputusan utama |

Gate ini merupakan pemeriksaan manual untuk cakupan admin dan analitik. Pemeriksaan aksesibilitas menyeluruh, pembaca layar, beban trafik produksi, dan Core Web Vitals lapangan belum dilakukan.

## 6. Keputusan, asumsi, dan risiko

- Hanya satu admin disediakan. Registrasi, banyak peran, akun pelanggan, dan Better Auth tidak ditambahkan.
- Penghapusan UI menggunakan Sampah. Foto dan terjemahan tetap tersedia untuk pemulihan. Tidak ada tombol penghapusan permanen.
- EN dan ID dapat diterbitkan secara terpisah. Metadata penulis dan foto dipakai bersama sehingga perubahan publik memerlukan konfirmasi.
- Pelacakan mulai tersedia setelah aktivasi. Data historis sebelum fitur ini tidak dapat direkonstruksi. Ad blocker, JavaScript nonaktif, atau jaringan terputus dapat mengurangi event yang diterima.
- UUID hanya mengidentifikasi satu pemuatan halaman. Rasio bukan metrik pengunjung unik dan belum membuktikan reservasi selesai. Kebijakan privasi produksi perlu menjelaskan pelacakan tersebut sebelum deployment.
- Tampilan admin dan API memakai noindex dan no-store. Aplikasi lokal hanya diterbitkan ke loopback 8080. HTTPS, secure cookie, pemantauan, dan konfigurasi operasional tetap diperlukan saat deployment ke publik.
- Password disimpan sebagai hash. Nilai password pengguna tidak dimasukkan ke source, dokumentasi, atau contoh environment. `.env.docker` memuat rahasia lokal dan tetap diabaikan Git.
- Container memakai source hasil build. Perubahan source memerlukan build ulang dan pembuatan ulang aplikasi, dengan volume tetap dipertahankan.
- Ringkasan harian memproses timestamp dengan cursor PHP. Pendekatan ini dipilih untuk trafik awal website lokal. Agregasi database perlu ditinjau jika volume event meningkat signifikan.
- Volume Docker memberikan persistensi lokal. Cadangan di luar perangkat, pemantauan scheduler, dan prosedur pemulihan operasional masih perlu disiapkan untuk produksi.
- Tidak ada deployment, pesan kepada pelanggan, perubahan database sumber, penghapusan volume, staging, atau commit.
