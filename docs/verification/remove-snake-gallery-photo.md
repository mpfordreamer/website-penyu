# Verifikasi penghapusan foto ular

Tanggal: 22 Desember 2026. Implementasi dan pemeriksaan selesai.

Foto `WhatsApp-Image-2025-03-08-at-15.00.31-1.jpeg` dihapus dari render komponen galeri bersama. Beranda dan Galeri menampilkan 12 sumber unik dengan urutan `[0, 3, 5, 10, 12, 1, 2, 9, 13, 6, 7, 8]`. Indeks konfigurasi dan referensi artikel tetap stabil.

## Perubahan dan alasan desain

- Ponsel: satu foto per baris agar foto mudah dilihat pada layar sempit.
- Tablet: foto pertama seluruh lebar, empat baris pasangan, lalu satu baris tiga potret. Pembagian enam track menghindari foto terakhir yang sendirian.
- Desktop: empat baris berisi tiga foto; potret memakai span 4 pada grid 12 track agar baris terakhir penuh.
- Rasio, crop, gap, warna Compass, Instrument, sudut, tautan native, dan fallback yang ada dipertahankan. Tidak menambahkan foto pengganti, kontrol, abstraksi, atau dependensi.
- Komponen bersama melayani dua halaman. Sumber foto dalam galeri tidak digandakan untuk mengisi grid. Foto yang juga terdapat pada bab kunjungan mendukung konteks berbeda dan tetap tersedia.

Arah: dokumentasi konservasi untuk calon pengunjung, mengikuti fotografi editorial yang ada; ENERGY 2 / RHYTHM 3 / MOTION 2. Perubahan galeri tidak menambahkan gerakan. Antislop during berasal dari pilihan sesi pengguna; ponytail full digunakan untuk menjaga perubahan kecil dan lengkap.

## Pemeriksaan yang dijalankan

```powershell
& '.tools/php84/php.exe' artisan test --filter='BulihContentTest|reservation_landing_structure_is_independent_of_published_catalog_records'
node --check .tools/remove-marked-gallery/review.cjs
node --check .tools/compass-layout/verify-visual.cjs
git diff --check
```

- **PASS:** 15 tes terarah, 1.730 asersi. Kedua bahasa mencakup jumlah dan urutan foto, ketiadaan foto sasaran, keunikan sumber, metadata, tautan, dan struktur beranda.
- **PASS:** kedua runner valid secara sintaksis; `git diff --check` bersih.
- **PASS:** 64 kasus Chrome: `/en`, `/id`, `/en/gallery`, `/id/gallery`; preferensi light/dark; lebar 320, 390, 639, 640, 768, 1024, 1025, dan 1440px.
- **PASS:** pola baris aktual `[1×12]`, `[1,2,2,2,2,3]`, atau `[3,3,3,3]` sesuai breakpoint. Setiap baris memenuhi kedua tepi grid dan memiliki tinggi rata; tidak ada foto bertumpuk atau overflow horizontal.
- **PASS:** 24 tautan foto diklik dengan input mouse native. URL hasil navigasi sama dengan `href`; dokumen remote diintersep oleh runner setelah navigasi untuk menjaga pengujian terkontrol.
- **PASS:** Tab mengikuti urutan 12 foto, fokus terlihat, Enter membuka sumber foto terakhir pada kedua galeri.
- **PASS:** gambar yang diblokir memakai fallback dan mempertahankan 12 frame; Galeri Indonesia tetap memiliki urutan benar ketika JavaScript dinonaktifkan.
- **PASS:** empat screenshot seluruh galeri; seluruh 12 foto berhasil didekode pada setiap screenshot. Screenshot ponsel, tablet, dan desktop diperiksa secara visual.
- **PASS:** nol runtime exception dan nol error/peringatan konsol aplikasi.
- **PASS:** kontras fallback `#0F172A` pada `#FFFFFF` dihitung 17,85:1, melewati 4,5:1.

Runner: `.tools/remove-marked-gallery/review.cjs`. Bukti mesin: [.tools/remove-marked-gallery/report.json](../../.tools/remove-marked-gallery/report.json).

Screenshot:

- [Galeri ponsel, 390px](../../.tools/remove-marked-gallery/en-gallery-390.png)
- [Galeri tablet, 768px](../../.tools/remove-marked-gallery/en-gallery-768.png)
- [Galeri desktop, 1440px](../../.tools/remove-marked-gallery/en-gallery-1440.png)
- [Galeri beranda desktop, 1440px](../../.tools/remove-marked-gallery/en-home-1440.png)

## Bukti klik per foto

Setiap PASS berarti input mouse native membuka URL sumber yang sama dengan `href` dan sesuai urutan konfigurasi. Pengujian dijalankan pada EN, 390px, light; metadata dan layout diperiksa pada seluruh matriks 64 kasus.

| Indeks | Sumber | Beranda | Galeri |
|---|---|---|---|
| 0 | `1000549705.jpg` | PASS | PASS |
| 3 | `TVwzKSXis9xWu6Nas8Qxb1sCSFrkXdFAMoWm1Kk3.jpg` | PASS | PASS |
| 5 | `WhatsApp-Image-2025-03-08-at-15.00.33-3.jpeg` | PASS | PASS |
| 10 | `WhatsApp-Image-2025-03-08-at-15.00.31-2.jpeg` | PASS | PASS |
| 12 | `WhatsApp-Image-2025-03-08-at-15.00.32-3.jpeg` | PASS | PASS |
| 1 | `1001148828.jpg` | PASS | PASS |
| 2 | `bksda-bali-lepasliarkan-5-penyu-sisik-di-nusa-peni-800-2025-02-27-085254_0.jpg` | PASS | PASS |
| 9 | `WhatsApp-Image-2025-03-08-at-15.00.32-2.jpeg` | PASS | PASS |
| 13 | `WhatsApp-Image-2025-03-08-at-15.00.33-2.jpeg` | PASS | PASS |
| 6 | `WhatsApp-Image-2025-03-08-at-15.00.33.jpeg` | PASS | PASS |
| 7 | `WhatsApp-Image-2025-03-08-at-15.00.33-1.jpeg` | PASS | PASS |
| 8 | `WhatsApp-Image-2025-03-08-at-15.00.31.jpeg` | PASS | PASS |

## Delivery Gate antislop

Cakupan gate: perubahan komponen galeri bersama, selector `.bulih-gallery`, dan perilaku galeri yang diwariskan. Bukti berupa diff sumber, tes terarah, matriks browser, klik native, serta screenshot di atas.

### Hard Gate

| Aturan | Status dan bukti |
|---|---|
| R-02 | PASS: tidak menambahkan copy UI atau em dash. |
| R-03 | PASS: 64 kasus tanpa overflow atau foto bertumpuk; frame foto tetap lebih besar dari target sentuh 44px. |
| R-17 | PASS: diff tidak menambahkan statistik atau angka pemasaran. |
| R-18 | PASS: diff tidak menambahkan testimonial atau identitas orang. |
| R-23 | PASS: hanya menghapus foto yang diminta; screenshot merupakan bukti pengujian. |
| R-24 | PASS: tidak menambahkan navigasi; tes konten memverifikasi tujuan bahasa dan halaman yang tersedia. |
| R-25 | PASS: warna teks tidak berubah; kontras fallback dihitung 17,85:1. |
| R-26 | PASS: seluruh 24 tautan galeri diklik dan membuka URL sumber yang benar. |
| R-27 | PASS: galeri merupakan daftar statis 12 foto; ruang frame tersedia selama loading dan fallback error diuji. Tidak ada pengambilan daftar dinamis atau state kosong baru. |
| R-28 | PASS: tidak menambahkan FAQ. |
| R-32 | PASS: Tab mengikuti urutan DOM, fokus terlihat, dan Enter bekerja pada kedua galeri. |
| R-33 | PASS: perubahan ditulis langsung di komponen Blade dan CSS melalui patch sumber. |
| R-34 | PASS: 64 kasus mencakup kedua preferensi tema; tampilan terang yang sudah dipilih tetap berfungsi. |
| R-35 | PASS: aplikasi dijalankan, 64 kasus diperiksa, 24 tautan diklik, dan nol error konsol aplikasi. |
| R-36 | PASS: tidak menambahkan klaim keamanan, kepatuhan, performa, atau pelanggan. |
| R-37 | PASS: identitas Compass dan susunan fotografi yang ada menjadi arah; alasan perubahan baris tertulis. |
| R-38 | PASS: 12 foto berasal dari sumber konfigurasi yang sudah ada; seluruhnya didekode untuk screenshot. |
| R-39 | PASS: tautan native mempertahankan nama aksesibel, alt, cursor pointer, fokus dan active; tidak ada kontrol atau animasi baru. |
| R-40 | PASS: dimensi seluruh foto diverifikasi; prioritas foto pertama halaman Galeri dan lazy loading beranda tetap. Tidak menambahkan skrip pihak ketiga atau mengklaim metrik lapangan. |

### Purpose-Gate

| Aturan | Status dan bukti |
|---|---|
| R-01 | PASS: tidak menambahkan warna, gradient, atau glow. |
| R-04 | PASS: tidak menambahkan ikon. |
| R-06 | PASS: Instrument yang ada dipertahankan untuk kesinambungan editorial. |
| R-07 | PASS: grid CSS mengatur foto; tidak menambahkan pola grid dekoratif. |
| R-08 | PASS: tidak menambahkan panah tombol. |
| R-09 | PASS: tidak menambahkan badge. |
| R-10 | PASS: tidak menambahkan glassmorphism. |
| R-12 | PASS: bayangan yang ada tidak diubah; perubahan hanya pada span dan selector crop. |
| R-13 | PASS: tidak menambahkan glow. |
| R-14 | PASS: rasio landscape dan portrait mengikuti konten; tiga potret mengisi baris terakhir. |
| R-19 | PASS: tidak menambahkan animasi; matriks memakai reduced motion. |
| R-22 | PASS: tidak menambahkan ilustrasi. |

### Liveliness

| Item | Status dan bukti |
|---|---|
| Dials eksplisit | PASS: ENERGY 2 / RHYTHM 3 / MOTION 2 mengikuti arah yang ada. |
| Konsistensi dials | PASS: foto konservasi nyata dan variasi landscape/portrait tetap; tidak menambah gerakan. |
| Fokus visual | PASS: foto pertama menonjol pada tablet/ponsel; kelompok landscape dan portrait terbaca pada screenshot. |
| Whitespace | PASS: gap konsisten; setiap baris memenuhi tepi grid tanpa sel pengisi. |
| Aksen | PASS: cobalt yang ada tetap pada tautan/fokus; tidak menambahkan aksen. |
| Motif identitas | PASS: fotografi konservasi, Instrument, dan framing Compass dipertahankan. |
| Design Read | PASS: arah dan alasan layout tercatat dalam rencana yang disetujui dan dokumen ini. |

### Craftsmanship dan Quality Locks

| Item | Status dan bukti |
|---|---|
| C-1 | PASS: pembagian track memiliki alasan konkret, yaitu baris penuh untuk 12 foto. |
| C-2 | PASS: seluruh tautan foto bekerja; tidak menambahkan kontrol. |
| C-3 | PASS: hanya dokumentasi yang ada; tidak menambahkan section pengisi. |
| C-4 | PASS: matriks breakpoint/tema, keyboard, fallback error, dan tanpa JavaScript lulus. |
| C-5 | PASS: foto dan metadata berasal dari konfigurasi yang ada. |
| R-05 | PASS: tidak menambahkan template section atau mosaik dekoratif; susunan mengikuti jumlah dan orientasi foto. |
| R-11 | PASS: radius yang ada tetap. |
| R-15 | PASS: tidak menambahkan CTA. |
| R-16 | PASS: tidak menambahkan copy atau buzzword. |
| R-20 | PASS: foto konservasi Bulih Bali dan identitas visual yang ada tetap, terlihat pada screenshot. |
| R-21 | PASS: pilihan tampilan terang yang ada tetap; light/dark perangkat diperiksa. |
| R-29 | PASS: palet tidak diubah. |
| R-30 | PASS: tidak menambahkan arah visual atau meniru produk baru. |
| R-31 | PASS: alasan pembagian lebar, orientasi, pengulangan lintas konteks, dan reuse komponen tertulis. |

## Batas verifikasi

Baseline sebelum perubahan memiliki satu kegagalan `HomepageLayoutTest`: metadata foto perencanaan menyebut 738×375, sedangkan aset aktual 2770×1408. Metadata/aset tersebut tidak diubah; suite penuh tidak diulang sesudah perubahan. Tes yang terdampak oleh galeri lulus.

Runner Compass hanya diperbarui pada asersi jumlah galeri dan diperiksa sintaksnya; asersi historis lain belum diselaraskan dengan homepage terbaru. Verifikasi browser memakai runner galeri yang sudah diperbaiki.

Docker Desktop tidak berjalan. Aplikasi diuji dengan PHP portable 8.4 pada localhost:8095 dan database SQLite khusus di `.tools/remove-marked-gallery/verification.sqlite`; tidak menggunakan database artikel pengguna. Tidak melakukan deployment atau mengukur Lighthouse/Core Web Vitals.
