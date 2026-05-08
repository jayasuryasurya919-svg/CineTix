# Username dan Password

## Akun admin dari seeder

Seeder utama: `database/seeders/AdminSeeder.php`

| Role | Email/Username | Password | Catatan |
| --- | --- | --- | --- |
| Admin/Owner default | `admin@cinetix.test` | `Admin12345!` | Dipakai jika `ADMIN_SEED_EMAIL` dan `ADMIN_SEED_PASSWORD` tidak diubah di `.env`. |

## Seeder reset password admin

Seeder tambahan: `database/seeders/ResetAdminPasswordSeeder.php`

| Role | Email/Username | Password | Catatan |
| --- | --- | --- | --- |
| Admin pertama di database | email admin pertama | `admin123` | Berlaku hanya jika seeder reset ini dijalankan manual. |

## Akun user

Tidak ditemukan akun user default hardcoded di seeder utama. User dapat dibuat melalui:

- `/user/register`
- Google OAuth melalui `/user/auth/google/redirect` jika konfigurasi Google aktif.

## Catatan keamanan

- Password default hanya untuk development/demo.
- Untuk production, ganti password admin setelah deploy.
- Jangan simpan password production di dokumen yang dibagikan luas.
