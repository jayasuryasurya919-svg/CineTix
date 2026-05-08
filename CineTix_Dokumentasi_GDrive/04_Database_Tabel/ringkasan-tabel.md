# Ringkasan Database dan Tabel

## Database lokal

Konfigurasi lokal yang terbaca:

- DB connection: `mysql`
- DB host: `127.0.0.1`
- DB port: `3306`
- DB database: `cinetix`
- DB username: `root`
- DB password: mengikuti konfigurasi lokal Laragon/MySQL, tidak ditulis di paket ini.

## Tabel inti aplikasi

| Tabel | Fungsi |
| --- | --- |
| `users` | Data akun user/pelanggan. |
| `admins` | Data akun admin dan status approval admin. |
| `events` | Data event, detail event, poster, desain tiket, owner/admin, dan invitation password. |
| `venues` | Data lokasi/venue event. |
| `studios` | Data studio/ruang/area event. |
| `jadwals` | Jadwal event, tanggal, jam, harga, dan kuota. |
| `bookings` | Data pemesanan tiket user. |
| `booking_details` | Detail item/tiket di dalam booking. |
| `vouchers` | Data voucher/promo. |
| `user_vouchers` | Voucher yang diklaim user. |
| `wishlists` | Event yang disimpan user. |
| `reviews` | Review/rating dari user. |
| `notifications` | Notifikasi user/admin. |
| `audit_logs` | Log aktivitas sistem/admin/user. |
| `app_settings` | Pengaturan aplikasi seperti konfigurasi pembayaran. |
| `password_reset_tokens` | Token reset password. |
| `sessions` | Data session. |
| `cache`, `cache_locks` | Cache Laravel. |
| `jobs`, `job_batches`, `failed_jobs` | Queue/job Laravel. |

## File pendukung

- Folder `migrations/` berisi seluruh definisi dan perubahan struktur tabel.
- Folder `seeders/` berisi data awal seperti admin, data cinema/event, dan voucher.
- File `ringkasan-migration-source.txt` berisi indeks migration yang membuat/mengubah tabel.

## Catatan migration

Nama tabel pemesanan pernah berubah dari `pemesanans`/`detail_pemesanans` ke `bookings`/`booking_details`. Pastikan database production menjalankan seluruh migration terbaru agar nama tabel sesuai kode aplikasi terbaru.
