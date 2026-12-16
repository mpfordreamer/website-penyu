# Landing page reservasi Bulih Bali

Perapian terbaru ada pada [perapian tampilan alami](natural-display-refinement.md). Struktur dan CTA tetap; foto, hierarki, spasi dan Gallery dirapikan, serta CTA hero kini terlihat pada viewport pertama seluruh kasus homepage yang diperiksa.

Revisi terbaru ada pada [palet, grid dan bab sticky Compass](compass-reference-layout.md). Lima section, copy, brand, font dan CTA tetap; palet Compass tetap, bab sticky, grid dan footer menggantikan komposisi sebelumnya. Hasil berikut mencatat implementasi reservasi awal.

Revisi tipografi terbaru ada pada [gaya headline Instrument Serif](headline-typography.md). H1–H4 kini menggunakan Serif 400 normal seperti judul Plan Your Visit with Clear Information; ukuran tiap tingkat dan struktur reservasi tetap. Hasil di bawah mencatat implementasi landing page sebelum revisi font.

## 1. Ringkasan dan tujuan

Homepage menjadi landing page bisnis untuk kunjungan wisata dan edukasi konservasi penyu. Urutannya tepat lima section: Hero, Masalah & Solusi, Detail Penawaran, Bukti Kredibilitas, dan CTA Penutup. Reservasi dilakukan melalui WhatsApp publik yang sudah digunakan website, lalu dikonfirmasi bersama tim.

CTA tersedia pada header desktop, menu ponsel, hero, dan penutup. Font Instrument, palet laut, tema otomatis, identitas Bulih Bali, serta empat halaman pendukung dipertahankan. Kriteria penerimaan: penawaran jelas, semua CTA bekerja, tidak ada section penutup ganda, dan layout nyaman pada desktop/ponsel.

## 2. Analisis dan desain teknis

Repository menggunakan Laravel, Blade, CSS dan JavaScript biasa. Tautan WhatsApp publik berasal dari config Bulih yang sama dengan kontak/chat; nomor legacy Penyu tidak digunakan oleh CTA baru. Formulir permintaan kunjungan masih dinonaktifkan dan tidak diaktifkan oleh perubahan ini. Tidak ada backend pemesanan, kalender ketersediaan atau pembayaran baru.

REA sebelumnya mengamati fpmbali.com pada desktop dan ponsel, termasuk header, hero, profil dengan foto bertumpuk, panel misi, serta kartu kegiatan. Referensi hanya digunakan untuk komposisi; teks, foto, font, warna dan identitas FPM Bali tidak disalin.

Lebar isi maksimum 1160px dan teks hero maksimum 960px; gutter berada di luar batas isi tersebut. Header sticky minimum 80px; hamburger hanya terlihat di bawah 1024px. Satu pemilih EN/ID tampil pada semua ukuran. Spacing section 48px pada ponsel dan 64–96px desktop, sudut foto/panel 24px, input 12px dan tombol membulat. Nilai token warna serta keluarga/bobot font tetap.

Arah antislop: ENERGY 2 / RHYTHM 3 / MOTION 1. Foto penyu menjadi fokus hero, dua foto bertumpuk memberi konteks kunjungan, panel menyusun detail, dan foto dokumentasi memberi bukti yang dapat dilihat. Bayangan hijau hanya mengangkat foto; kartu menggunakan border. Motion yang sudah ada dipertahankan tanpa animasi dekoratif baru.

## 3. Perubahan dan hasil implementasi

| File/bagian | Perubahan |
|---|---|
| `resources/views/pages/home.blade.php` | Lima section bisnis, CTA hero, detail kunjungan, langkah reservasi manual dan dokumentasi galeri. |
| `resources/views/components/reservation-link.blade.php` | Komponen native bersama; prop boolean compact default false, label bilingual, WhatsApp atau fallback Contact, atribut tab baru hanya untuk WhatsApp. |
| `resources/views/components/navigation.blade.php` | CTA desktop/menu yang saling eksklusif, lima tautan tetap, dan pemilih bahasa tunggal. |
| `resources/views/components/bulih-banner.blade.php`, `resources/views/layouts/app.blade.php` | Prop boolean reservation default false; homepage memakai CTA penutup di dalam main, halaman lain tetap memakai banner donasi. Metadata mengikuti penawaran baru; salinan paragraf footer yang mengulang banner dihapus. |
| `public/css/penyu.css` | Header sticky, lebar isi, foto bertumpuk, panel/detail/proses, responsivitas, offset anchor dan fokus skip link. Aturan section homepage lama yang tidak digunakan dihapus. |
| `lang/en/bulih.php`, `lang/id/bulih.php` | Copy reservasi bilingual; key homepage lama yang tidak lagi dipanggil diganti. Konten halaman pendukung tetap. |
| Tes Feature dan README | Verifikasi struktur baru, semua lokasi CTA, fallback, bahasa, metadata, serta kompatibilitas halaman pendukung/fitur lama. |

Hero Indonesia: Wisata Edukasi Penyu di Bulih Bali. Hero Inggris: Visit Bulih Bali Turtle Conservation. Tombol utama Reservasi via WhatsApp / Reserve via WhatsApp; tombol kedua menuju #visit-details. Anchor #more dipertahankan pada Masalah & Solusi. Penutup memakai #reserve.

Masalah & Solusi membahas tanggal, kegiatan dan kebutuhan pengunjung; foto indeks 4 menjadi utama dan indeks 1 menjadi inset. Detail Penawaran berisi tiga fokus dan tiga langkah: hubungi tim, sampaikan rencana, dan konfirmasikan kegiatan/waktu/biaya. Bukti Kredibilitas memakai foto indeks 0, 2 dan 5 dengan tautan Gallery. Tidak ada foto yang diulang pada section homepage tersebut.

CTA memakai URL yang sama dengan chat publik, tanpa prefill data atau pengiriman otomatis. Jika WhatsApp tidak tersedia, label berubah menjadi Hubungi Bulih Bali / Contact Bulih Bali dan menuju Contact. Pengulangan CTA diperlukan untuk akses navigasi, penawaran awal dan keputusan setelah membaca. Chat tetap satu; navigasi header/footer tetap membantu pada posisi berbeda. Tidak ditambahkan testimoni reservasi, rating, angka keberhasilan, logo klien, harga, jam atau kapasitas buatan.

## 4. Tahapan implementasi

1. **Selesai:** copy bilingual dan komponen CTA bersama.
2. **Selesai:** lima section, foto dan panel mengikuti komposisi yang disetujui.
3. **Selesai:** CTA header/menu/hero/penutup, fallback dan banner halaman pendukung.
4. **Selesai:** browser, screenshot, Delivery Gate dan dokumentasi hasil akhir.

## 5. Pengujian dan verifikasi

Sudah dijalankan: `.tools/php84/php.exe artisan test --compact`, **45 tes lulus, 1.552 asersi**. Blade berhasil dikompilasi melalui artisan view:cache; node --check pada script aplikasi dan runner browser berhasil. Preview lokal mengembalikan HTTP 200. Tes mencakup lima section dalam urutan yang diminta, dua CTA main, lima navigasi footer, tidak ada formulir atau banner ganda, label bilingual, URL publik yang konsisten, fallback tanpa WhatsApp, dimensi/fallback foto dan halaman pendukung.

**120 kombinasi browser lulus:** lima halaman, dua bahasa, dua tema perangkat, dan lebar 320/390/768/1023/1024/1440px. Struktur, header sticky, font, metadata/dimensi foto, kontrol 44px, cursor, kontras AA dan tanpa overflow berhasil diperiksa. Nilai tema manual lama sengaja dibuat bertentangan dengan perangkat dan terbukti diabaikan. Satu kelompok bahasa dan satu varian CTA header/menu terlihat pada setiap ukuran.

Klik yang benar-benar diperiksa pada desktop dan ponsel:

- CTA header/menu, hero, penutup dan chat membuka tab dengan URL WhatsApp yang benar; koneksi keluar diblokir, **0 pesan dikirim**.
- Detail hero membuka #visit-details; panduan membuka halaman visitor-guide dan dokumentasi membuka Gallery dalam bahasa yang sesuai.
- Kelima navigasi menuju halaman yang benar; EN/ID mempertahankan halaman pada kedua tampilan.
- Menu bekerja melalui Enter/Tab/Escape; fokus pertama dalam panel adalah CTA Reservasi dan Escape mengembalikannya ke summary. Skip link memindahkan fokus ke main.
- Gambar hero/konten yang sengaja diblokir mempertahankan teks dan CTA. Menu/anchor bekerja tanpa JavaScript; forced-colors dan perubahan tema perangkat saat halaman terbuka berhasil.

Error JavaScript/konsol aplikasi **0**. Error gambar yang sengaja diblokir, host foto eksternal dan skrip ad-block yang disisipkan browser dipisahkan dari error aplikasi. Tes fallback tanpa WhatsApp membuktikan label Contact, rute lokal dan tanpa atribut tab baru pada semua lokasi komponen.

Screenshot sudah ditinjau pada desktop 1440×900, ponsel 390×844 dan ponsel pendek 320×568. Seluruh section, foto bertumpuk, detail/proses, dokumentasi dan penutup diperiksa. Temuan chat menutupi pengantar pada layar pendek diperbaiki: pengantar mendapat ruang di kanan dan tombol tidak lagi mengalami pengurangan lebar dua kali. Matriks 120 kombinasi dijalankan ulang dengan pemeriksaan tabrakan chat terhadap judul, pengantar dan tombol hero, lalu lulus. Screenshot 320px diambil ulang dan memperlihatkan teks/CTA yang tidak tertutup. Pada ponsel pendek, hero tumbuh mengikuti konten dan dapat digulir.

Artefak berada di `.tools/reservation-landing/`: report.json, review.cjs, home-1440.png, home-390.png dan home-320-short.png. Folder ini diabaikan Git. Tidak ada skor Lighthouse atau Web Vitals baru yang diklaim.

Delivery Gate antislop untuk cakupan revisi ini:

- **Hard Gate R-02/R-17/R-18/R-23/R-36/R-38 PASS:** copy baru tidak menggunakan em dash, angka hasil, rating, testimoni atau identitas buatan. Layanan dan foto mengikuti pilihan pengguna. Testimoni donasi tidak dipakai sebagai bukti reservasi.
- **Hard Gate R-03 PASS:** 120 kombinasi tanpa overflow; kontrol minimum 44px, hero utuh dan tabrakan chat diperiksa. Screenshot desktop/ponsel ditinjau setelah perbaikan.
- **Hard Gate R-24/R-26/R-35 PASS:** navigasi, bahasa, detail, panduan, galeri, seluruh CTA dan chat benar-benar diklik; fallback internal diperiksa melalui tes; server lokal berjalan, Blade/test/sintaks lulus dan error aplikasi 0.
- **Hard Gate R-25/R-34 PASS:** kontras teks AA pada kelima halaman, kedua bahasa dan tema; hero diuji dengan asumsi konservatif foto putih di bawah overlay 72%. Tema mengikuti perangkat dan berubah langsung.
- **Hard Gate R-27/R-28 PASS:** media memiliki ruang, loading dan fallback yang sudah tersedia. Tidak ada data reservasi asinkron atau FAQ baru; CTA tidak menampilkan keberhasilan pemesanan buatan.
- **Hard Gate R-32/R-39 PASS:** kontrol native bernama, alt/dimensi, cursor, fokus, hover/active, Enter/Tab/Escape, skip link, tanpa JavaScript, reduced motion dan forced-colors diperiksa. Tidak ada kontrol disabled baru atau ARIA yang mengganti peran native.
- **Hard Gate R-33/R-37/R-40 PASS:** perubahan langsung pada Blade/CSS, arah pengguna tercatat, tidak ada script penambal UI atau aset baru; hero HTML eager/fetchpriority high, foto pendukung berdimensi/lazy. File kit dan script aplikasi tidak diedit.
- **Purpose-Gate R-01/R-04/R-06/R-07/R-08/R-09/R-10/R-12/R-13/R-14/R-19/R-22 PASS:** overlay menjaga keterbacaan, foto bertumpuk menunjukkan konteks berbeda, panel menyusun detail dan bayangan hijau mengangkat foto. Tidak ada ikon generik, badge, glow, blur, latar grid, ilustrasi atau animasi baru. Tombol membulat dibedakan dari panel/input, dengan alasan identitas dan fungsi tercatat.
- **Liveliness PASS:** ENERGY 2 / RHYTHM 3 / MOTION 1 tercatat; hero foto, split planning, kartu/proses, dokumentasi dan CTA memiliki komposisi berbeda. Foto penyu/palet laut memberi identitas; whitespace memisahkan informasi; aksen pasir menandai CTA hero/penutup.
- **Craftsmanship C-1/C-2/C-3/C-4/C-5 dan Quality Locks R-05/R-11/R-15/R-16/R-20/R-21/R-29/R-30/R-31 PASS untuk revisi:** lima section berasal dari kebutuhan pengguna, CTA konkret dan bekerja, tidak ada filler atau klaim buatan, kondisi/breakpoint diperiksa, font/palet tetap satu sistem. Perulangan CTA header/menu/hero/penutup secara eksplisit diminta pengguna dan melayani posisi penggunaan berbeda; kode/logikanya dipakai bersama.

Finish gate otomatis skill desain menghasilkan **GATE: OFF (no build active)**. Ini bukan kelulusan gate otomatis. Audit sebelumnya mencatat 38 temuan terbuka; daftar historisnya tetap pada [audit UI](bulih-bali-ui-audit.md), tidak di-reset atau diklaim terselesaikan. Performa lapangan dan pemesanan nyata tidak diuji.

## 6. Keputusan, asumsi, dan risiko

Pengguna telah mengonfirmasi layanan kunjungan wisata/edukasi, reservasi melalui WhatsApp yang tampil saat ini, cakupan homepage dengan empat halaman pendukung, serta CTA tambahan. Metode: antislop during berdasarkan pilihan sesi dan ponytail full.

Foto utama 736px dapat terlihat lembut pada desktop besar. Foto dokumentasi bergantung pada host sumber. Ketersediaan akun WhatsApp, respons operator dan konfirmasi kunjungan nyata tidak diuji; UI tidak menjanjikan pemesanan otomatis. Klaim sumber halaman pendukung tidak diverifikasi ulang dan tidak dijadikan hasil reservasi.

Tidak ada perubahan API, skema database, .env, pembayaran, pengumpulan permintaan, dependensi, file kit atau skill global. Tidak ada situs diterbitkan.
