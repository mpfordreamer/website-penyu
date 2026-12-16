# Palet laut, bayangan foto, dan ikon chat

## 1. Ringkasan dan tujuan

Terapkan pilihan pemilik: biru laut dalam, teal, putih buih, hijau lamun, dan aksen pasir. Pertahankan tata letak, font, foto, isi lengkap Bulih Bali, serta fungsi kelima halaman. Foto mendapat tepi dan bayangan hijau lembut; tombol mengambang menggunakan gelembung chat dengan tiga titik.

Kriteria penerimaan: warna konsisten dalam kedua tema, teks terbaca, bayangan tidak mengubah ukuran foto atau menyebabkan overflow, dan tombol chat tetap membuka tujuan WhatsApp yang sama.

## 2. Analisis dan desain teknis

Website memakai Laravel/Blade dan CSS publik tanpa proses build frontend. Palet diterapkan melalui variabel bersama agar halaman dan komponen lama ikut konsisten. Arah desain adalah tempat konservasi penyu: warna laut menyatukan foto bawah air dan pantai, hijau lamun mengangkat bingkai foto, dan pasir menandai aksi pada hero/footer. ENERGY 2 / RHYTHM 3 / MOTION 1 tetap dipertahankan.

| Elemen | Tema terang | Tema gelap |
|---|---|---|
| Latar halaman | `#F2F8F7` | `#062B36` |
| Panel | `#FFFFFF` | `#0B3E49` |
| Teks utama | `#073B4C` | `#EDF7F4` |
| Teks pendukung | `#496970` | `#ADCAC6` |
| Tombol utama | `#0B6678` | `#8ACDBA` |
| Teks tombol | `#FFFFFF` | `#062B36` |
| Garis pemisah | `#C8DCD8` | `#315B61` |
| Pasir | `#E6D7B5` | `#E6D7B5` |

Hero, statistik dan footer menggunakan `#073B4C` dengan teks terang. Overlay hero dan metadata warna browser mengikuti warna tersebut. Tema mengikuti preferensi sistem atau pilihan tersimpan seperti sebelumnya.

Bayangan diterapkan pada bingkai luar: hero, komponen foto konten, thumbnail galeri dan foto pantai footer. Tema terang menggunakan tepi 1px `rgba(35,122,87,.40)` dan bayangan `0 10px 24px rgba(35,122,87,.18)`. Tema gelap memakai tepi `rgba(138,205,186,.55)` dan bayangan `0 10px 24px rgba(138,205,186,.22)`. Ponsel menggunakan offset 6px dan blur 16px. Foto yang gagal dimuat dan forced-colors tidak menggunakan bayangan. Fokus keyboard mendapat outline pada bingkai luar agar tidak terpotong oleh zoom foto.

## 3. Perubahan yang diusulkan dan hasil implementasi

| File | Hasil |
|---|---|
| `public/css/penyu.css` | Palet laut dalam kedua tema, overlay, bayangan hijau pada bingkai luar, fallback dan fokus aksesibel. |
| `resources/views/layouts/app.blade.php` | Metadata warna laut dan SVG chat bergaris dengan tiga titik. |
| `README.md` dan dokumen audit UI | Catatan revisi terbaru serta bukti pemeriksaan. |

Tombol mengambang tetap berukuran 56px, berada di kanan bawah dengan safe-area, memiliki label aksesibel bilingual, dan membuka tautan WhatsApp yang sudah dikonfigurasi. Tidak ada perubahan API atau skema database.

## 4. Tahapan implementasi

1. **Selesai:** perbarui palet bersama, overlay dan metadata.
2. **Selesai:** tambahkan bayangan pada bingkai foto, penanganan fallback/fokus, dan ikon chat.
3. **Selesai:** verifikasi browser berhasil dan screenshot desktop/ponsel serta tema terang telah diperiksa. Hasil gate tercatat di bawah.

## 5. Pengujian dan verifikasi

Selesai: pengujian regresi Laravel **42 tes lulus, 1.159 asersi**. Blade berhasil dikompilasi dan sintaks JavaScript aplikasi valid. Tidak ada tes unit baru untuk perubahan dekoratif ini.

Kontras palet yang dihitung: teal/putih **6,59:1**, pasir/biru gelap **8,48:1**, dan hijau laut/laut dalam **8,19:1**. Pemeriksaan browser aktual mencakup teks dan latar yang dirender; navigasi transparan dinilai terhadap hero di belakangnya.

Selesai: **100 kombinasi** halaman/bahasa/tema/lebar pada 320/390/768/1024/1440px. Seluruh kombinasi lolos pemeriksaan palet aktual, kontras teks, bayangan bingkai, tidak ada overflow horizontal, posisi judul, serta ikon/label/tautan dan ukuran 56px tombol chat.

Selesai: fokus bingkai foto dan tombol chat, menu/Escape dan pemulihan fokus, pergantian tema, fallback gambar tanpa bayangan, forced-colors tanpa bayangan, serta navigasi native dan tautan chat tanpa JavaScript. Tidak ada pesan dikirim. Laporan tersimpan pada `.tools/ocean-browser-report.json`.

Screenshot skill desain pada 1440px dan 390px telah diperiksa. Bukti tema terang untuk Home dan Contact pada kedua ukuran juga diperiksa. Bayangan tetap terlihat lembut di luar bingkai, foto tidak berubah ukuran, dan ikon chat terbaca jelas. Artefak pemeriksaan tersimpan di `.tools/` dan `.taste-skill/` yang diabaikan Git.

Finish gate pada revisi ini mengembalikan **GATE: OFF (no build active)**. Audit sebelumnya telah ditutup setelah tiga putaran dengan 38 temuan tata letak dan lima waiver; hasil OFF tidak dianggap sebagai kelulusan baru dan tidak dijalankan ulang sesuai instruksi skill. Seluruh temuan dan alasan waiver sebelumnya tetap tersedia di [audit UI](bulih-bali-ui-audit.md). Tidak ada file kit yang diubah.

## 6. Keputusan, asumsi, dan risiko

Pemilik memilih palet laut seimbang. Pilihan ini menjadi arah warna terbaru. Intensitas bayangan lembut mengikuti default rencana. Bayangan dibatasi pada foto untuk menonjolkan media konservasi; permintaan pemilik berlaku sebagai pengecualian terhadap batas jumlah elemen berbayang pada skill UI.

Isi sumber, foto, font, tata letak, animasi foto, draf email dan fungsi lama dipertahankan. Tidak ada foto baru, layanan chat, pembayaran, migrasi, perubahan `.env`, penerbitan website atau pengiriman pesan. Ketergantungan gambar pada host referensi tetap berlaku.

Audit desain sebelumnya berakhir `GATE: OPEN 38`; temuan tinggi layar/grid yang diwarisi tetap dicatat secara terpisah. Hasil revisi ini tidak dianggap lulus hanya karena pemeriksaan sebelumnya selesai.
