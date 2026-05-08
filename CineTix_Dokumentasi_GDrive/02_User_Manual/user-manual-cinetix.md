# User Manual CineTix

## Gambaran aplikasi

CineTix/Eventix adalah aplikasi ticketing event yang memiliki area publik, user, dan admin. Pengunjung dapat melihat event, mencari jadwal, daftar/login, melakukan booking, membayar, mengunggah bukti pembayaran, dan membuka tiket. Admin mengelola venue, studio, event, jadwal, booking, verifikasi pembayaran, voucher, review, laporan, dan audit log.

## Alur user

1. Buka halaman utama `/`.
2. Lihat daftar event atau jadwal melalui `/showtimes`.
3. Login melalui `/user/login` atau daftar melalui `/user/register`.
4. Pilih event dan jadwal.
5. Buat booking melalui menu booking user.
6. Lakukan pembayaran:
   - manual dengan upload bukti pembayaran, atau
   - Midtrans jika fitur diaktifkan.
7. Tunggu verifikasi admin.
8. Setelah disetujui, buka tiket melalui halaman detail booking.
9. User dapat memberi review setelah event/booking selesai.

## Alur admin

1. Buka `/admin/login`.
2. Login menggunakan akun admin.
3. Kelola data utama:
   - venue,
   - studio,
   - event,
   - jadwal,
   - voucher.
4. Cek daftar booking di menu pemesanan.
5. Verifikasi pembayaran:
   - approve jika bukti valid,
   - reject jika bukti tidak sesuai.
6. Gunakan laporan/export untuk rekap data.
7. Owner admin dapat menyetujui/menolak request akun admin.

## Fitur utama

- Landing page dan daftar showtimes.
- Search dan suggestion event.
- Login/register user dan admin.
- Login user via Google OAuth.
- Manajemen event, venue, studio, jadwal.
- Booking tiket.
- Upload bukti pembayaran manual.
- Integrasi Midtrans opsional.
- Voucher dan klaim voucher user.
- Wishlist event.
- Review dan moderasi review.
- Notifikasi user/admin.
- Laporan dan export.
- Audit log aktivitas.

## Halaman penting

- `/` - landing page.
- `/showtimes` - daftar jadwal/event.
- `/search` - pencarian publik.
- `/user/login` - login user.
- `/user/register` - registrasi user.
- `/user/bookings` - daftar booking user.
- `/admin/login` - login admin.
- `/admin` - dashboard admin.
- `/admin/events` - manajemen event.
- `/admin/jadwals` - manajemen jadwal.
- `/admin/pemesanans` - manajemen pemesanan.
- `/admin/settings/payment` - pengaturan pembayaran.
- `/admin/reports` - laporan.

## Catatan operasional

- Setelah deploy, pastikan `APP_URL` sesuai domain.
- Jalankan migration sebelum demo.
- Pastikan folder `storage`, `bootstrap/cache`, dan upload writable.
- Jalankan `php artisan storage:link` bila file upload tidak tampil.
- Jangan aktifkan `APP_DEBUG=true` di production.
