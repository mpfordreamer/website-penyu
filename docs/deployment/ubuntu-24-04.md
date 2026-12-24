# Setup VPS Ubuntu 24.04

Setup ini menjalankan Laravel dan Apache, MySQL 8.4, serta scheduler Laravel melalui Docker. Caddy berjalan pada host untuk menyediakan HTTPS dan meneruskan request ke `127.0.0.1:8080`. Vercel tidak digunakan untuk deployment ini.

## Persiapan

- Gunakan VPS Ubuntu 24.04 baru dengan akses SSH dan `sudo`. RAM 4 GB disarankan untuk proses build dan MySQL, dengan disk minimal 20 GB.
- Arahkan DNS A domain ke IPv4 VPS. Jika ada record AAAA, pastikan IPv6 tersebut juga menuju VPS yang sama dan dapat diakses.
- Izinkan TCP 80 dan 443 pada firewall VPS serta firewall provider. Pertahankan port SSH yang Anda gunakan. Port 8080 hanya tersedia di loopback dan MySQL tidak diterbitkan ke host.
- Pastikan repository Git dapat diakses dari VPS. Untuk repository privat, siapkan SSH deploy key dengan akses baca. Jangan memasukkan token atau password dalam URL repository.
- Skrip memerlukan port 80, 443, dan 8080 belum digunakan. Skrip tidak ditujukan untuk migrasi instalasi yang sudah ada.

## Salin dan jalankan

Dari PowerShell di folder proyek Windows, salin blok berikut. Isi alamat IP serta username SSH ketika diminta. Skrip lokal diunggah langsung sehingga tidak perlu melakukan commit atau push untuk mengirim skrip setup.

```powershell
$vpsAddress = Read-Host 'Alamat IP VPS'
$vpsUser = Read-Host 'Username SSH VPS'
scp .\scripts\setup-ubuntu.sh "${vpsUser}@${vpsAddress}:setup-ubuntu.sh"
if ($LASTEXITCODE -ne 0) { throw 'Upload skrip gagal.' }
ssh -t "${vpsUser}@${vpsAddress}" 'bash ~/setup-ubuntu.sh'
```

Jika SSH memakai port khusus, tambahkan `-P PORT` pada `scp` dan `-p PORT` pada `ssh`.

Skrip meminta URL repository, domain, dan nomor WhatsApp. Password MySQL serta APP_KEY dibuat acak dan disimpan di `~/bulih-bali/.env.docker` dengan izin privat. Username admin adalah `balibulihpenyu`, dengan password baru yang dimasukkan melalui prompt tersembunyi.

Skrip mengubah `bootstrap/app.php` pada clone VPS untuk membaca `TRUSTED_PROXIES`. Hanya loopback dan gateway jaringan Docker yang dipercaya. Pengaturan ini menjaga URL HTTPS dan informasi request dari Caddy. Perubahan source pada VPS ini perlu dipertahankan ketika memperbarui repository. Jika jaringan Docker dibuat ulang dan alamat gateway berubah, perbarui `TRUSTED_PROXIES` lalu buat ulang container aplikasi serta scheduler.

## Data dan verifikasi

Instalasi membuat database baru dan mengimpor tiga artikel awal dari repository. Artikel yang ditambahkan lewat admin lokal, akun lokal, foto upload, dan analitik lokal tidak otomatis dipindahkan. Migrasi data tersebut memerlukan cadangan database dan storage tersendiri.

Skrip menjalankan audit dependensi produksi, migrasi tanpa reset, impor artikel awal, health check container, dan pemeriksaan `/up` melalui loopback serta HTTPS. Audit yang gagal menghentikan setup untuk ditinjau. Pemeriksaan `/up` tidak menggantikan pengujian homepage, login, CRUD artikel, upload foto, atau klik WhatsApp.

Skrip bersifat instalasi awal dan berhenti jika folder atau volume Bulih Bali sudah ada. Bila terjadi kegagalan setelah folder dibuat, data dipertahankan. Jangan menghapus folder, volume, atau mengganti kunci untuk mencoba ulang. Periksa pesan error dan lanjutkan langkah yang gagal secara terarah.

Untuk melihat status dan log, jalankan pada VPS.

```bash
cd ~/bulih-bali
sudo docker compose --env-file .env.docker ps
sudo docker compose --env-file .env.docker logs --tail=100 app scheduler
sudo journalctl -u caddy --no-pager -n 50
```

Cadangkan database, volume storage, dan `.env.docker` ke lokasi privat di luar VPS. Jangan menjalankan `docker compose down -v`. Skrip tidak mengatur firewall, backup terjadwal, SMTP, atau mesin penulis artikel.

## Mesin penulis artikel

Opsional. Tanpa langkah ini, website berjalan seperti biasa dan kotak **Tulis artikel dengan AI** tidak tampil.

1. Jalankan mesinnya di VPS yang sama, mengikuti bagian B di README proyek SEO-Automation. Container `seo-automation` memakai jaringan `bulih-bali_default` dan tidak membuka port.
2. Tambahkan dua baris ini ke `~/bulih-bali/.env.docker`. Tokennya sama dengan `TOKEN_PENYU` di mesin.

```dotenv
ARTICLE_ENGINE_URL=http://seo-automation:8080
ARTICLE_ENGINE_TOKEN=
```

3. Cadangkan database, lalu bangun ulang aplikasi dan jalankan migrasi. Migrasi menambah satu tabel, `article_requests`.

```bash
cd ~/bulih-bali
sudo docker compose --env-file .env.docker build app
sudo docker compose --env-file .env.docker run --rm app php artisan migrate --force
sudo docker compose --env-file .env.docker up -d app scheduler
```

Untuk memeriksa sambungannya, jalankan `sudo docker compose --env-file .env.docker exec app php artisan articles:sync-requests`. Untuk mematikannya, kosongkan `ARTICLE_ENGINE_URL` dan jalankan `up -d app scheduler` lagi. Langkah ini belum dijalankan pada VPS.

## Batas pemeriksaan

Sintaks Bash diperiksa dengan `bash -n` dalam container sementara tanpa jaringan dan dengan filesystem read-only. Potongan Python diperiksa dan dijalankan pada fixture lokal dengan data uji untuk memastikan nilai environment tidak berulang dan konfigurasi produksi terisi. Hasil transformasi `bootstrap/app.php` lolos pemeriksaan sintaks PHP. `git diff --check` juga berhasil.

Konfigurasi disusun berdasarkan repository saat ini. Instalasi pada VPS pengguna belum dijalankan. Hasil build, audit dependensi, penerbitan sertifikat HTTPS, dan pengujian aplikasi di VPS harus dibuktikan saat skrip dijalankan.
