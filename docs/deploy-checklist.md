# Eventix Deploy Checklist

## 1. Persiapan File
- Pastikan folder yang diupload hanya source aplikasi yang diperlukan.
- Jangan ikut upload `.env` production lama dari mesin lain.
- Jangan ikut upload `storage/logs/*.log`, file bukti pembayaran lama, atau cache bootstrap dari environment lain.
- Pastikan `vendor/` ada jika hosting tidak mendukung `composer install`.

## 2. Konfigurasi `.env`
- Set `APP_ENV=production`
- Set `APP_DEBUG=false`
- Set `APP_URL` sesuai domain aktif.
- Jika app dibuka dari root domain, jangan arahkan `ASSET_URL` ke subfolder yang berbeda.
- Isi kredensial database hosting dengan benar.
- Isi `APP_KEY` valid.
- Sesuaikan `GOOGLE_REDIRECT_URI` dengan URL callback production.
- Sesuaikan `GOOGLE_REDIRECT_URI` dengan URL callback production (Pastikan sama persis dengan di Google Cloud Console, termasuk protokol https/http).

## 3. Database dan Migration
- Import database awal jika ada.
- Jalankan seluruh migration terbaru.
- Wajib pastikan kolom ini sudah ada di hosting:
  - `events.admin_id`
  - seluruh kolom desain tiket pada `events`
  - field approval admin pada `admins`
  - field verifikasi pembayaran pada `bookings`
- Setelah deploy, cek `migrations` table dan pastikan tidak ada migration yang tertinggal.

## 4. Storage dan File Upload
- Pastikan folder upload bisa ditulis hosting:
  - `storage/`
  - `bootstrap/cache/`
  - `public/uploads/`
  - `storage/app/public/`
- Jika aplikasi memakai storage public, pastikan symlink atau struktur publiknya sesuai hosting.
- Uji upload:
  - poster event
  - bukti pembayaran
  - foto profil admin

## 5. Cache Laravel
- Jalankan setelah upload config final:
  - `php artisan optimize:clear`
- Jika hosting mendukung, opsional lanjut:
  - `php artisan config:cache`
  - `php artisan route:cache`
  - `php artisan view:cache`
- Jangan pakai cache route lama setelah ada perubahan route admin.

## 6. Smoke Test Setelah Deploy
- Buka halaman ini dan pastikan bukan 404/500:
  - `/`
  - `/showtimes`
  - `/admin/login`
  - `/admin/events`
  - `/admin/events/create`
  - `/user/login`
  - `/user/bookings/create`
- Login admin.
- Buat event baru.
- Buat jadwal baru.
- Login user.
- Buat booking.
- Upload bukti pembayaran.
- Approve pembayaran dari admin.
- Buka tiket user.

## 7. Hal yang Wajib Dicek di Hosting
- Route `/admin/events/create` harus membuka form create, bukan terbaca sebagai detail event.
- Event yang sudah selesai tidak boleh tampil di landing/showtimes/search user-publik.
- Event selesai yang pernah diwishlist masih boleh tampil di halaman wishlist user.
- Sidebar admin harus scroll vertikal, bukan melebar horizontal.

## 8. Keamanan dan Data
- Ganti semua password default sebelum demo/live.
- Pastikan hanya satu akun owner aktif sesuai kebutuhan.
- Jangan tinggalkan secret Google/API dan DB di file zip yang dibagikan.
- Bersihkan bukti pembayaran dummy dan event smoke test sebelum presentasi produksi.

## 9. Jika Ada Error Lagi
- Cek `storage/logs/laravel.log`
- Cek apakah migration terbaru sudah masuk.
- Cek apakah route/cache lama masih tersimpan.
- Cek permission folder upload.
- Cek apakah URL asset dan URL aplikasi saling konsisten.
- Jika error `redirect_uri_mismatch` pada Google Login: Samakan URL di Google Console dengan `GOOGLE_REDIRECT_URI` di `.env`.
