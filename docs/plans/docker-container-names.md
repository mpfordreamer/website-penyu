# Penamaan container Docker tanpa akhiran nomor

Dokumen implementasi Bulih Bali, 21 Desember 2026.

## 1. Ringkasan dan tujuan

Tetapkan nama container yang mudah dikenali tanpa akhiran `-1`, pertahankan data yang sudah tersedia, dan aktifkan kembali website serta scheduler.

| Layanan | Nama container | Fungsi |
| --- | --- | --- |
| `app` | `bulih-bali-app` | Backend Laravel dan Apache untuk website serta admin |
| `db` | `bulih-bali-db` | Database MySQL |
| `scheduler` | `bulih-bali-scheduler` | Menjalankan tugas terjadwal Laravel |

## 2. Analisis dan desain teknis

Compose sebelumnya menghasilkan nama otomatis dengan akhiran nomor. Penamaan eksplisit menggunakan `container_name` memenuhi permintaan tanpa mengubah nama layanan, port, koneksi internal, atau volume.

Saat inspeksi, aplikasi dan scheduler berhenti. MySQL sudah menerima koneksi, tetapi healthcheck gagal karena environment container memilih `database/database.sqlite` sebagai nama database. Aplikasi tetap memakai `bulih` dan dapat membaca data melalui koneksi tersebut.

Database lokal kini ditetapkan sebagai `bulih` pada layanan MySQL. Pengaturan ini mencegah nilai `DB_DATABASE` dari terminal mengubah target database MySQL. `.env.docker`, password, dan kunci aplikasi tidak diubah.

Ponytail `full` digunakan untuk memilih perubahan terkecil yang lengkap. Prinsip Antislop diterapkan pada dokumentasi agar fungsi layanan dan bukti pemeriksaan jelas. UI dan konten website tidak diubah.

## 3. Perubahan yang diimplementasikan

| File | Perubahan |
| --- | --- |
| `compose.yaml` | Tiga `container_name` eksplisit dan nama database MySQL lokal `bulih` |
| `README.md` | Tabel fungsi layanan, nama baru, penjelasan scheduler, dan batas Docker lokal |

Nama layanan `app`, `db`, dan `scheduler` tetap digunakan. `DB_HOST=db` dan port loopback 8080 tetap berlaku. Tidak ada perubahan API, skema database, atau kode Laravel. Tidak ada komponen maupun kontrol UI tambahan.

## 4. Tahapan implementasi

1. Periksa nama container, kesehatan MySQL, dan keberadaan volume. Penyebab kegagalan healthcheck ditemukan melalui koneksi baca.
2. Ambil snapshot jumlah dan hash record serta foto sebelum perubahan. Snapshot tersimpan di folder `.tools/docker-transfer/` yang diabaikan Git.
3. Ubah konfigurasi nama dan database lokal, lalu validasi konfigurasi dalam lingkungan normal serta lingkungan dengan `DB_DATABASE` yang bertentangan.
4. Buat ulang ketiga container dengan project dan volume yang sama. Container lama dengan akhiran `-1` digantikan oleh container baru.
5. Bandingkan snapshot, periksa kesehatan layanan, daftar jadwal, dan akses HTTP.

## 5. Pengujian dan verifikasi

Seluruh pemeriksaan berikut telah dijalankan.

| Pemeriksaan | Hasil |
| --- | --- |
| Validasi Compose | Lulus melalui `config --quiet` |
| Nama dan konfigurasi | Ketiga nama benar, koneksi `db`, port 8080, dan volume sesuai |
| Variabel terminal yang bertentangan | `DB_DATABASE=database/database.sqlite` tetap menghasilkan database MySQL `bulih` |
| Status container | Aplikasi dan database sehat, scheduler berjalan |
| Container lama | Ketiga container dengan akhiran `-1` sudah tidak tersedia |
| Volume | `bulih-bali_mysql_data` dan `bulih-bali_app_storage` tetap terpasang |
| Data | Hash cocok untuk tiga artikel, enam terjemahan, satu admin, dan tabel pengalaman, permintaan, serta analitik |
| Foto upload | Snapshot tetap cocok, jumlah foto upload saat pemeriksaan nol |
| Jadwal Laravel | Daftar jadwal tersedia, proses scheduler menggunakan image aplikasi yang sama |
| HTTP | `/`, `/admin`, `/en/articles`, `/id/articles`, dan `/css/admin.css` mengembalikan 200 |
| Pemeriksaan whitespace | `git diff --check` lulus |

Tes Laravel lengkap tidak diulang untuk perubahan konfigurasi dan dokumentasi ini. Verifikasi terakhir yang sudah tersedia untuk kode aplikasi tetap tercatat pada dokumen admin artikel.

## 6. Keputusan, asumsi, dan risiko

- Penamaan eksplisit menyediakan satu instance setiap layanan pada mesin Docker ini. Nama yang sama tidak dapat dipakai oleh project kedua pada mesin yang sama.
- Database lokal menggunakan nama `bulih`, sesuai konfigurasi aplikasi yang sudah tersedia.
- Scheduler dipertahankan untuk retensi analitik. Tugas notifikasi dan retensi permintaan kunjungan tetap mengikuti pengaturan aktivasi sebelumnya.
- Volume tidak dihapus, database tidak direset, dan tidak ada migrasi yang dijalankan.
- Pengulangan nama layanan dalam konfigurasi diperlukan untuk menghubungkan layanan dan menjaga perintah Compose tetap konsisten. Dokumentasi fungsi layanan dipusatkan pada satu tabel.
- Pembuatan ulang container menyebabkan jeda layanan sementara. Website kembali dapat diakses setelah proses selesai.
- Implementasi ini hanya mencakup Docker lokal. Deployment Vercel dan otomatisasi artikel SEO tidak dilakukan.
