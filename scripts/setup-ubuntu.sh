#!/usr/bin/env bash
# Instalasi baru Bulih Bali pada VPS Ubuntu 24.04.
set -Eeuo pipefail
trap 'printf "Setup berhenti pada baris %s. Periksa pesan error sebelumnya. Data tidak dihapus.\n" "$LINENO" >&2' ERR

source /etc/os-release
if [[ "$ID" != ubuntu || "$VERSION_ID" != 24.04 ]]; then
    printf 'Skrip ini memerlukan Ubuntu 24.04.\n' >&2
    exit 1
fi

read -r -p 'URL Git repository Anda (tanpa token/password dalam URL): ' REPOSITORY </dev/tty
read -r -p 'Domain website, tanpa https:// atau path: ' DOMAIN </dev/tty
read -r -p 'Nomor WhatsApp internasional, misalnya 628..., atau kosong untuk menonaktifkan: ' WHATSAPP </dev/tty
[[ -n "$REPOSITORY" ]]
if [[ ! "$DOMAIN" =~ ^[A-Za-z0-9][A-Za-z0-9.-]*\.[A-Za-z]{2,63}$ ]]; then
    printf 'Domain tidak valid. Gunakan nama domain tanpa protokol atau path.\n' >&2
    exit 1
fi
if [[ -n "$WHATSAPP" && ! "$WHATSAPP" =~ ^[1-9][0-9]{7,14}$ ]]; then
    printf 'Nomor WhatsApp harus terdiri dari 8 sampai 15 digit internasional.\n' >&2
    exit 1
fi

PROJECT_DIR="$HOME/bulih-bali"
if [[ -e "$PROJECT_DIR" ]]; then
    printf 'Folder %s sudah ada. Skrip instalasi baru tidak menimpanya.\n' "$PROJECT_DIR" >&2
    exit 1
fi

sudo -v
if sudo ss -H -lnt '( sport = :80 or sport = :443 or sport = :8080 )' | grep -q .; then
    printf 'Port 80, 443, atau 8080 sudah dipakai. Gunakan VPS baru atau sesuaikan layanan yang sudah ada.\n' >&2
    exit 1
fi

sudo apt-get update
sudo apt-get install -y ca-certificates git openssl curl python3 docker.io docker-compose-v2 caddy
sudo systemctl enable --now docker
if sudo docker volume inspect bulih-bali_mysql_data >/dev/null 2>&1 || sudo docker volume inspect bulih-bali_app_storage >/dev/null 2>&1; then
    printf 'Volume Bulih Bali sudah tersedia. Skrip berhenti agar kredensial dan data lama tidak berubah.\n' >&2
    exit 1
fi

git clone -- "$REPOSITORY" "$PROJECT_DIR"
cd "$PROJECT_DIR"
[[ -f compose.yaml && -f Dockerfile && -f .env.example && -f bootstrap/app.php ]]
umask 077
cp .env.example .env.docker
APP_KEY="base64:$(openssl rand -base64 32)"
DATABASE_PASSWORD="$(openssl rand -hex 32)"
DATABASE_ROOT_PASSWORD="$(openssl rand -hex 32)"
export APP_KEY DOMAIN WHATSAPP DATABASE_PASSWORD DATABASE_ROOT_PASSWORD

python3 <<'PY'
import os
from pathlib import Path

path = Path('.env.docker')
values = {
    'APP_NAME': '"Bulih Bali"', 'APP_ENV': 'production', 'APP_DEBUG': 'false',
    'APP_KEY': os.environ['APP_KEY'], 'APP_URL': 'https://' + os.environ['DOMAIN'],
    'DB_CONNECTION': 'mysql', 'DB_HOST': 'db', 'DB_PORT': '3306', 'DB_DATABASE': 'bulih',
    'DB_USERNAME': 'bulih_app', 'DB_PASSWORD': os.environ['DATABASE_PASSWORD'],
    'MYSQL_ROOT_PASSWORD': os.environ['DATABASE_ROOT_PASSWORD'],
    'SESSION_DRIVER': 'database', 'SESSION_SECURE_COOKIE': 'true',
    'CACHE_STORE': 'database', 'LOG_CHANNEL': 'stderr', 'ANALYTICS_ENABLED': 'true',
    'PENYU_WHATSAPP_NUMBER': os.environ['WHATSAPP'],
    'PENYU_HERO_IMAGE': 'images/bulih-hero-high-res.jpg',
    'PENYU_BANNER_IMAGE': 'images/seaturtle-nusapenida.webp',
}
lines = []
for line in path.read_text().splitlines():
    key = line.split('=', 1)[0]
    lines.append(key + '=' + values.pop(key) if key in values else line)
lines.extend(key + '=' + value for key, value in values.items())
path.write_text('\n'.join(lines) + '\n')

# Percayai hanya alamat reverse proxy yang akan ditentukan setelah jaringan dibuat.
bootstrap = Path('bootstrap/app.php')
source = bootstrap.read_text()
anchor = '        $middleware->web(prepend:'
if '$middleware->trustProxies(' in source:
    raise SystemExit('Konfigurasi trusted proxy sudah ada. Periksa konfigurasi tersebut sebelum melanjutkan.')
if source.count(anchor) != 1:
    raise SystemExit('Struktur bootstrap/app.php berbeda. Konfigurasi trusted proxy perlu diperiksa.')
source = source.replace(anchor, "        $middleware->trustProxies(at: env('TRUSTED_PROXIES', []));\n" + anchor)
bootstrap.write_text(source)
PY
unset APP_KEY DATABASE_PASSWORD DATABASE_ROOT_PASSWORD

bulih_compose() {
    sudo docker compose --env-file .env.docker "$@"
}

bulih_compose up -d --wait --wait-timeout 180 db
GATEWAY="$(sudo docker network inspect bulih-bali_default --format '{{(index .IPAM.Config 0).Gateway}}')"
[[ -n "$GATEWAY" ]]
printf 'TRUSTED_PROXIES=127.0.0.1,%s\n' "$GATEWAY" >> .env.docker

bulih_compose build app
bulih_compose run --rm --no-deps app composer audit --locked --no-dev
bulih_compose run --rm --no-deps app php artisan migrate --force
bulih_compose run --rm --no-deps app php artisan articles:import-current
bulih_compose up -d --wait --wait-timeout 180 app scheduler

printf '\nBuat password admin baru yang kuat, minimal 12 karakter. Input disembunyikan.\n'
bulih_compose exec app php artisan admin:create balibulihpenyu </dev/tty

sudo mkdir -p /etc/caddy/sites-enabled
if sudo test -e /etc/caddy/sites-enabled/bulih-bali.caddy; then
    printf 'Konfigurasi Caddy Bulih Bali sudah ada. File tidak ditimpa.\n' >&2
    exit 1
fi
printf '%s {\n    reverse_proxy 127.0.0.1:8080\n}\n' "$DOMAIN" | sudo tee /etc/caddy/sites-enabled/bulih-bali.caddy >/dev/null
if ! sudo grep -Fxq 'import /etc/caddy/sites-enabled/*' /etc/caddy/Caddyfile; then
    printf '\nimport /etc/caddy/sites-enabled/*\n' | sudo tee -a /etc/caddy/Caddyfile >/dev/null
fi
sudo caddy validate --config /etc/caddy/Caddyfile
sudo systemctl enable --now caddy
sudo systemctl reload caddy

bulih_compose ps
curl --fail --silent --show-error http://127.0.0.1:8080/up >/dev/null
printf '\nLayanan lokal berhasil diperiksa. Verifikasi HTTPS berikut memerlukan DNS dan port 80/443 yang benar.\n'
curl --fail --silent --show-error --retry 6 --retry-delay 10 --retry-all-errors --connect-timeout 10 --max-time 20 "https://$DOMAIN/up" >/dev/null
printf '\nWebsite: https://%s\nAdmin: https://%s/admin\nFolder: %s\n' "$DOMAIN" "$DOMAIN" "$PROJECT_DIR"
printf 'Cadangkan database, storage, dan .env.docker secara privat. Jangan menjalankan docker compose down -v.\n'
