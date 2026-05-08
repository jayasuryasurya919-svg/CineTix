# Konfigurasi Server CineTix

## Stack aplikasi

- Framework: Laravel 12.
- PHP requirement project: `^8.2`.
- PHP lokal yang terdeteksi: `8.3.24`.
- Composer lokal yang terdeteksi: `2.4.1`.
- Node.js lokal yang terdeteksi: `v22.18.0`.
- npm lokal yang terdeteksi: `11.13.0`.
- Database lokal: MySQL/MariaDB via Laragon.

## Konfigurasi lokal

Konfigurasi `.env` lokal yang aman dicatat:

- `APP_NAME=CineTix`
- `APP_ENV=local`
- `APP_DEBUG=true`
- `APP_URL=http://127.0.0.1:8000`
- `DB_CONNECTION=mysql`
- `DB_HOST=127.0.0.1`
- `DB_PORT=3306`
- `DB_DATABASE=cinetix`
- `DB_USERNAME=root`
- `MAIL_MAILER=log`
- `GOOGLE_REDIRECT_URI=http://127.0.0.1:8000/user/auth/google/callback`
- `MIDTRANS_ENABLED=false`
- `MIDTRANS_IS_PRODUCTION=false`

## Konfigurasi production yang wajib disesuaikan

- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL=https://domain-aktif`
- `APP_KEY` harus valid.
- Database hosting harus diisi sesuai server.
- `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, dan `GOOGLE_REDIRECT_URI` harus sama dengan Google Cloud Console.
- Jika Midtrans dipakai, isi `MIDTRANS_SERVER_KEY`, `MIDTRANS_CLIENT_KEY`, dan mode production/sandbox.
- Mail SMTP harus diisi jika fitur email/notifikasi email digunakan.

## Perintah setup umum

```bash
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## Permission folder

Pastikan folder berikut writable:

- `storage/`
- `bootstrap/cache/`
- `public/uploads/`
- `storage/app/public/`

## Smoke test setelah deploy

- Buka `/`.
- Buka `/showtimes`.
- Buka `/admin/login`.
- Login admin.
- Buat event dan jadwal.
- Login user.
- Buat booking.
- Upload bukti pembayaran.
- Approve pembayaran dari admin.
- Buka tiket user.

## Keamanan

- Jangan upload `.env` asli ke Drive publik.
- Jangan membagikan secret API/DB ke folder yang aksesnya terlalu luas.
- Ganti password default sebelum production.
- Pastikan `APP_DEBUG=false` di production.
