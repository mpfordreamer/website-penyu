# Memasang di VPS

Website, MySQL, dan scheduler berjalan dengan Docker di VPS Ubuntu atau Debian. HTTPS diurus oleh panel yang sudah ada, misalnya 1Panel. Bila port 80 dan 443 kosong, skrip memasang Caddy untuk itu. Vercel tidak dipakai.

## 1. Siapkan

- Arahkan DNS A domain atau subdomain website ke IP VPS.
- RAM 2 GB cukup bila ada swap 2 GB, juga bila n8n berjalan di VPS yang sama. Skrip berhenti dan menampilkan perintah swap bila RAM dan swap kurang dari 3 GB.
- Disk kosong minimal 10 GB.

| Container | Memori saat diuji di laptop |
|---|---|
| Website | 45 MB, naik saat ramai |
| MySQL | 200 MB |
| Scheduler | 35 MB |
| Mesin penulis | 30 MB |

## 2. Pasang website

Dari PowerShell di folder proyek ini:

```powershell
$vps = Read-Host 'username@IP VPS'
scp .\scripts\setup-ubuntu.sh "${vps}:setup-ubuntu.sh"
ssh -t $vps 'bash ~/setup-ubuntu.sh'
```

Bila SSH memakai port khusus, tambahkan `-P PORT` pada `scp` dan `-p PORT` pada `ssh`.

Skrip meminta URL repository, domain, nomor WhatsApp, dan password admin baru. Username admin adalah `balibulihpenyu`. Skrip memakai Docker yang sudah ada, membuat password database acak di `~/bulih-bali/.env.docker`, lalu menampilkan port website. Port itu 8080, atau angka berikutnya bila sudah dipakai.

Skrip hanya untuk pemasangan pertama. Bila gagal di tengah jalan, jangan hapus folder atau volume. Baca pesannya, lalu lanjutkan dari langkah yang gagal.

## 3. Hubungkan domain di 1Panel

1. Buka *Websites > Create > Reverse Proxy*.
2. Isi domain website. Alamat tujuannya `http://127.0.0.1:PORT`, dengan port dari skrip.
3. Di pengaturan website itu, buka *HTTPS*, pilih atau buat sertifikat, lalu alihkan HTTP ke HTTPS.
4. Buka `https://DOMAIN/up`, lalu `https://DOMAIN/admin`.

Panel harus meneruskan `Host`, `X-Forwarded-For`, dan `X-Forwarded-Proto`. Bila halaman tampil tanpa gaya, `X-Forwarded-Proto` belum diteruskan.

## 4. Pasang mesin penulis

Boleh dilewati. Tanpa mesin ini, website berjalan seperti biasa dan kotak **Tulis artikel dengan AI** tidak tampil.

**Matikan dulu mesin di komputer lain** yang memakai Google Sheet yang sama. Bila keduanya menyala, satu topik bisa ditulis dua kali.

1. Pasang mesinnya di VPS yang sama, mengikuti bagian B di README proyek SEO-Automation.
2. Isi dua baris ini di `~/bulih-bali/.env.docker`. Tokennya sama dengan `TOKEN_PENYU` di mesin.

```dotenv
ARTICLE_ENGINE_URL=http://seo-automation:8080
ARTICLE_ENGINE_TOKEN=
```

3. Terapkan, lalu periksa sambungannya:

```bash
cd ~/bulih-bali
sudo docker compose --env-file .env.docker up -d app scheduler
sudo docker compose --env-file .env.docker exec app php artisan articles:sync-requests
```

Alamat `http://seo-automation:8080` tetap sama walaupun port website berubah, karena keduanya bertemu di jaringan Docker.

## 5. Pindahkan artikel dari laptop

Boleh dilewati. Website baru berisi tiga artikel awal dari repository. Langkah ini membawa artikel, draf, permintaan topik, foto, dan data mesin. **Semua artikel di VPS diganti** oleh versi laptop. Akun admin, pesan, dan statistik di VPS tidak berubah.

Kerjakan **sebelum mesin di VPS dinyalakan pertama kali**. Mesin yang menyala tanpa datanya tidak mengenal baris lama di Google Sheet.

Di PowerShell laptop, matikan mesinnya lebih dulu, lalu salin datanya:

```powershell
docker stop seo-automation
New-Item -ItemType Directory "$HOME\pindahan-vps"
Set-Location "$HOME\pindahan-vps"
docker exec bulih-bali-db sh -c 'MYSQL_PWD=$MYSQL_PASSWORD mysqldump --no-tablespaces --single-transaction -u$MYSQL_USER $MYSQL_DATABASE articles article_translations article_requests > /tmp/artikel.sql'
docker cp bulih-bali-db:/tmp/artikel.sql .
docker cp bulih-bali-app:/var/www/html/storage/app/article-images .
docker cp seo-automation:/data data-mesin
$vps = Read-Host 'username@IP VPS'
scp -r "$HOME\pindahan-vps" "${vps}:"
```

Di VPS, cadangkan database. Lanjutkan hanya bila baris terakhirnya `-- Dump completed on ...`:

```bash
umask 077
cd ~/bulih-bali
sudo docker compose --env-file .env.docker exec -T db sh -c 'MYSQL_PWD=$MYSQL_PASSWORD mysqldump --no-tablespaces --single-transaction -u$MYSQL_USER $MYSQL_DATABASE' > ~/cadangan-sebelum-pindah.sql
tail -n 1 ~/cadangan-sebelum-pindah.sql
umask 022
```

Perbarui website dengan langkah di **Memperbarui**, supaya tabelnya sama dengan laptop. Lalu pasang datanya. Ganti `DOMAIN` di baris `sed`, supaya tautan di Google Sheet mengarah ke website baru:

```bash
cd ~/bulih-bali
sudo docker compose --env-file .env.docker exec -T db sh -c 'MYSQL_PWD=$MYSQL_PASSWORD mysql -u$MYSQL_USER $MYSQL_DATABASE' < ~/pindahan-vps/artikel.sql
sudo docker cp ~/pindahan-vps/article-images/. bulih-bali-app:/var/www/html/storage/app/article-images/
sudo docker compose --env-file .env.docker exec app chown -R www-data:www-data storage/app/article-images

cd ~/seo-automation
sed -i 's#http://127.0.0.1:8080#https://DOMAIN#g' ~/pindahan-vps/data-mesin/*.json
sudo docker compose up --no-start --build
sudo docker run --rm -u 0 -v seo-automation_data:/data -v ~/pindahan-vps/data-mesin:/dari:ro seo-automation:local sh -c 'cp -r /dari/. /data/ && chown -R node:node /data'
sudo docker compose up -d
sudo docker compose logs
```

Folder `pindahan-vps` dan file cadangan berisi data pribadi. Hapus di laptop dan VPS setelah website baru diperiksa.

## Memperbarui

Cadangkan database lebih dulu.

```bash
cd ~/bulih-bali
git pull
sudo docker compose --env-file .env.docker build app
sudo docker compose --env-file .env.docker run --rm app php artisan migrate --force
sudo docker compose --env-file .env.docker up -d
```

## Status, log, dan cadangan

```bash
cd ~/bulih-bali
sudo docker compose --env-file .env.docker ps
sudo docker compose --env-file .env.docker logs --tail=100 app scheduler
```

Cadangkan database, volume storage, dan `.env.docker` ke tempat privat di luar VPS. Jangan menjalankan `docker compose down -v`, karena itu menghapus semua data. Skrip tidak mengatur firewall, cadangan terjadwal, atau SMTP.

## Yang sudah dan belum diuji

Sudah diuji di laptop: skrip dengan port 80, 443, dan 8080 terpakai (perintah Docker dan paketnya tiruan), pemulihan salinan database, URL HTTPS di belakang proxy, dan 120 permintaan bersamaan dalam batas memori. Belum diuji: pemasangan di VPS sungguhan, 1Panel, dan sertifikatnya.
