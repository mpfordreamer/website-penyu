GATE: OPEN 25 (batas putaran tercapai).

# Verifikasi galeri editorial seimbang

Tanggal: 23 Desember 2026. Galeri dan pembaruan Docker lokal selesai. Gate seluruh halaman masih membuka 25 temuan; hasil tersebut tidak dinyatakan sebagai PASS.

## Komposisi akhir

Kedua galeri memakai 12 foto dalam urutan `[0,3,6,7,8,12,9,13,1,5,10,2]`. Foto ular tetap dihapus dari URL, alt EN/ID, dan metadata ukuran. Indeks konfigurasi lainnya tetap stabil agar referensi artikel tidak bergeser.

| Kelompok | Foto | Desktop | Tablet | Rasio |
|---|---|---|---|---|
| Pembuka | 0, 3 | Dua kolom besar | Dua kolom | 4:3 |
| Potret | 6, 7, 8 | Tiga kolom | Tiga kolom | 4:5 |
| Detail | 12, 9, 13, 1 | Empat kolom | Dua kolom, dua baris | 1:1 |
| Kegiatan | 5, 10, 2 | Tiga kolom | Tiga kolom | 4:3 |

Di bawah 640px semua kelompok menjadi satu kolom. Batas 66rem dan margin otomatis memusatkan komposisi; judul mengikuti batas yang sama. Ukuran berubah antarbaris, sedangkan setiap baris tetap penuh dan memiliki tinggi foto yang sama.

Frame datar dan sudut lurus memberi fokus pada fotografi. Object-fit cover tetap; foto orang 6/7 memakai titik fokus atas agar wajah terlihat, iguana 8 tetap 50% 25%. Tidak menambah caption, overlay, kontrol, atau foto pengisi.

Kind place; Compass dan Instrument tetap; ENERGY 2 / RHYTHM 3 / MOTION 2. Metode: design-taste-frontend, antislop-ui, antislop during berdasarkan pilihan sesi, dan ponytail full. Tidak ada perubahan API, skema, dependensi, atau handler interaksi.

Komponen tetap digunakan bersama. Foto yang mirip dan pemakaian lintas bab/galeri dipertahankan sesuai pilihan 12 foto yang tersedia; sumber tidak digandakan untuk mengisi ruang.

## Pemeriksaan aktual

- PASS: 30 tes dengan 2.013 asersi, meliputi urutan, kelompok 2/3/4/3, metadata, referensi artikel, penghapusan foto ular, serta eager hanya pada foto pertama seluruh halaman Galeri.
- PASS: checker layout pada 1440×900, 1024×768, 820×1180, 768×1024, dan 390×844 tidak menemukan horizontal overflow.
- PASS: screenshot desktop, tablet, dan ponsel menunjukkan foto terisi, baris penuh, dan wajah/subjek terlihat.
- PASS: beranda dan Galeri EN/ID pada port 8080 merespons HTTP 200 dengan kelompok 2/3/4/3 dan 12 foto tanpa URL foto ular.
- PASS: CSS port 8080 menyajikan batas 66rem dan rasio potret 4:5 dari source terbaru.
- PASS: image Docker dibangun ulang, app/scheduler diperbarui dengan --no-deps, lalu cache konfigurasi dan compiled view dibersihkan.
- PASS: sebelum/sesudah tetap 3 artikel, 6 terjemahan, 0 experience, dan 0 inquiry; database dan volume data dipertahankan.
- PASS: runner lokal diperbarui dan diperiksa sintaksnya; git diff --check bersih. Runner tersebut tidak dijalankan, karena pemeriksaan browser menggunakan skrip milik skill.
- OPEN: gate beranda membuka 77 temuan setelah pengecualian; gate Galeri berakhir OPEN 25 pada putaran ketiga.
- OPEN: pemeriksaan performa mencatat 7 FAIL dan 9 WARN dari aset yang sudah tersedia.

Tautan native, alt, dimensi, fokus, dan fallback memakai komponen yang sama. Href/source diperiksa melalui tes render. Klik native dan simulasi gagal-gambar dari pemeriksaan sebelumnya tidak diulang setelah penataan ini; handler interaksi/fallback tidak diubah.

### Screenshot dan bukti

- [Area galeri dari Docker port 8080](../../.tools/remove-marked-gallery/editorial-live-gallery.png)
- [Halaman Docker lengkap, 1440px](../../.tools/remove-marked-gallery/editorial-live-8080.png)
- [Galeri desktop](../../.tools/remove-marked-gallery/editorial-gallery-1440.png)
- [Galeri tablet, 768px](../../.tools/remove-marked-gallery/editorial-gallery-768.png)
- [Galeri ponsel, 390px](../../.tools/remove-marked-gallery/editorial-gallery-390.png)
- [Checker lima ukuran](../../.tools/remove-marked-gallery/editorial-layout-check.json)
- [Gate beranda](../../.tools/remove-marked-gallery/editorial-gate-home-final.log)
- [Gate Galeri lengkap](../../.tools/remove-marked-gallery/editorial-gate-gallery-final.log)

## Pengecualian gate

File kit tidak diubah. Lima pengecualian berikut diproses pada gate terakhir:

| Check | Target | Alasan |
|---|---|---|
| gaming-suspect | public/assets/taste/motion/motion.js | Mode still-shot kit hanya aktif ketika data-motion bukan live. Aplikasi memakai data-motion=live, sehingga headless menerima gerakan yang sama dengan pengunjung. |
| edge-left | div.container.page-space figure.photo-frame | Foto merupakan sel di dalam komposisi 66rem yang dipilih pengguna, bukan blok batas halaman global. Tepi luar dan tinggi per baris sejajar pada screenshot. |
| edge-right | div.container.page-space figure.photo-frame | Setiap baris memenuhi lebar komposisi yang sama; tepi internal mengikuti grid 2/3/4 kolom, bukan grid global 12 kolom. |
| edge-left | header.hero.page-heading p.lead | Intro sejajar dengan judul dan tepi kiri galeri 66rem yang dipilih pengguna. |
| phone-number | div.bulih-footer-contact | Nomor kontak nyata telah dipertahankan atas instruksi pengguna; perubahan galeri tidak mengubah kontak. |

Pengecualian beranda tersimpan pada [waivers.editorial-home.json](../../.taste-skill/waivers.editorial-home.json). Kandidat awal dan konfigurasi sebelumnya diarsipkan pada [waivers.editorial-audit.json](../../.taste-skill/waivers.editorial-audit.json); hanya lima pengecualian aktif digunakan pada gate terakhir.

### Seluruh temuan yang masih terbuka

Sebagian menyangkut shell/copy/motion halaman yang dipertahankan, sebagian merupakan asumsi checker terhadap halaman koleksi foto dan komposisi berpusat. Semua tetap dicatat sebagai terbuka.

| No. | Check | Target checker |
|---|---|---|
| 1 | hero-fill | main#main-content > div.container.page-space > div.bulih-gallery "Photograph unavailable.   [1440, 390] |
| 2 | flush | div.bulih-gallery__row.bulih-gallery__row--pair > figure.photo-frame.photo-frame--standard  [1440, 390] |
| 3 | flush | div.bulih-gallery__row.bulih-gallery__row--activities > figure.photo-frame.photo-frame--st  [1440] |
| 4 | nav | header.site-header  [1440] |
| 5 | scroll-reveal | footer.site-footer.closing > section.home-visit-band "Let’s Keep Our Oceans Alive Save the  [1440, 390] |
| 6 | cta | main#main-content > div.container.page-space > header.hero.page-heading  [1440, 390] |
| 7 | copy-headline | main#main-content > div.container.page-space > header.hero.page-heading > h1 "Our Gallery"  [1440] |
| 8 | copy-fact | main#main-content > div.container.page-space > header.hero.page-heading > h1 "Our Gallery"  [1440] |
| 9 | moment-none | (the page)  [1440] |
| 10 | hero-screen | main#main-content > div.container.page-space "Our GalleryConnecting conservation effor"  [1440] |
| 11 | section-height | footer.site-footer.closing "Let’s Keep Our Oceans Alive Save the Tur"  [1440] |
| 12 | section-height | main#main-content > div.container.page-space "Our GalleryConnecting conservation effor"  [1440] |
| 13 | one-section | main#main-content > div.container.page-space "Our GalleryConnecting conservation effor"  [1440] |
| 14 | one-heading | footer.site-footer.closing > div.container.footer-layout > nav > h2.footer-heading "Menu"  [1440] |
| 15 | container-edges | main#main-content > div.container.page-space "Our GalleryConnecting conservation effor"  [1440] |
| 16 | container-edges | header.site-header "Bulih Bali Home About Articles Contact D"  [1440] |
| 17 | container-edges | a.skip-link "Skip to content"  [1440] |
| 18 | container-edges | footer.site-footer.closing > section.home-visit-band "Let’s Keep Our Oceans Alive Save the  [1440] |
| 19 | container-edges | footer.site-footer.closing > div.container.footer-bottom "Copyright © 2026. All rights res  [1440] |
| 20 | container-edges | footer.site-footer.closing > div.container.footer-layout > div.bulih-footer-contact > h2.f  [1440] |
| 21 | split-pair | footer.site-footer.closing > section.home-visit-band > div.container.home-band-layout "Let  [1440] |
| 22 | flush | div.bulih-gallery__row.bulih-gallery__row--activities > figure.photo-frame.photo-frame--st  [390] |
| 23 | edge-left | footer.site-footer.closing div.home-band-photo  [1440] |
| 24 | edge-right | footer.site-footer.closing div "Bulih Bali"  [1440] |
| 25 | edge-left | footer.site-footer.closing div.bulih-footer-contact "Contact +6281338585755 bulihbali"  [1440] |

Skill menghentikan putaran ketika batas tercapai: “Stop fixing: put these open FAILs and the waivers in your report, then finish.” Status akhir tetap GATE: OPEN 25; temuan tidak disamarkan atau dinyatakan lulus.

## Performa terukur

Perf.mjs memakai tiga load per ukuran pada 1440 dan 390px. Host sibuk, 51–72%; hasil timing adalah pengukuran CPU lokal, bukan data pengguna nyata atau skor Lighthouse.

| Temuan | Desktop | Ponsel |
|---|---|---|
| Total transfer, FAIL | 4.960,3 KiB | 3.333 KiB |
| Image bytes | WARN 2.400 KiB | FAIL 2.400,2 KiB |
| Gambar terbesar, FAIL | Logo 1.405,7 KiB | Logo 1.405,7 KiB |
| Gambar terlalu besar untuk frame, FAIL | 7 | 6 |

Tujuh FAIL merupakan total kedua ukuran. Semua media memiliki width/height; tidak ada request rusak atau WebGL. Layout shift tercatat 0,000 pada kedua ukuran. Logo dan file foto tidak diubah dalam pekerjaan komposisi ini.

Data lengkap: [editorial-perf.json](../../.tools/remove-marked-gallery/editorial-perf.json).

## Delivery Gate antislop untuk perubahan galeri

Status ini hanya mencakup perubahan galeri dan tidak menggantikan status OPEN gate seluruh halaman.

| Blok | Status dan bukti |
|---|---|
| Hard Gate | PASS: foto ular tidak ada pada empat respons Docker; 12 foto tetap nyata dan berukuran eksplisit; lima ukuran tidak overflow; tidak menambah klaim, aset, nav, form, atau kontrol. Metadata dan tujuan tautan diperiksa oleh 30 tes. |
| Purpose-Gate | PASS: variasi dipilih pengguna dan melayani pembuka/potret/detail/kegiatan; tiap baris penuh. Frame datar memberi fokus pada foto; palette, type, dan hover tidak ditambah atau diubah. |
| Liveliness | PASS: dials eksplisit; variasi 2/3/4/3 terlihat; whitespace memusatkan komposisi dan memisahkan kelompok; fotografi konservasi dan aksen cobalt tetap. |
| Craftsmanship | PASS: komponen bersama tanpa duplikasi logika; satu eager pada Galeri; DOM mengikuti urutan visual; referensi/data artikel tetap; hasil disajikan dan diperiksa di Docker port 8080. |

Checklist antislop-ui: identitas palette/type tetap; variasi mengikuti RHYTHM 3 melalui kelompok fotografi; tidak menambah bento dekoratif, ikon, badge, status palsu, caption, atau efek. Media/fallback memakai sistem yang ada. Dashboard, statistik, feed, chart, dan form baru tidak termasuk perubahan ini. Pemeriksaan shell halaman serta budget aset tetap OPEN seperti dirinci di atas.

## Batas verifikasi

Suite penuh tidak diulang; kegagalan metadata foto perencanaan yang pernah ditemukan tetap di luar perubahan ini. Tidak melakukan deployment situs online.

Pengujian awal memakai server/database khusus, lalu source diterapkan ke Docker lokal pengguna. Aset/pengaturan banner Docker di luar galeri dipertahankan. Potongan screenshot galeri berasal dari screenshot halaman Docker lengkap yang sama.
