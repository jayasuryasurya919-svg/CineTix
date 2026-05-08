<?php

use App\Models\Admin;
use Database\Seeders\WeekDataSeeder;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('admin:reset-password {email} {password?}', function () {
    $email = $this->argument('email');
    $password = $this->argument('password') ?? 'admin123';
    $ownerId = Admin::query()->orderBy('id')->value('id');

    $admin = Admin::updateOrCreate(
        ['email' => $email],
        [
            'name' => 'Admin Eventix',
            'password' => Hash::make($password),
            'is_approved' => true,
            'approved_at' => now(),
            'approved_by' => $ownerId,
            'rejected_at' => null,
            'approval_note' => null,
        ]
    );

    if (!$ownerId) {
        $admin->update(['is_owner' => true]);
    }

    $this->info("Admin password reset for {$admin->email}");
})->purpose('Reset or create admin password (default: admin123)');

Artisan::command('app:seed-week {--reset=1 : 1=hapus jadwal/booking lama, 0=tanpa reset}', function () {
    $shouldReset = filter_var((string) $this->option('reset'), FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE);
    $shouldReset = $shouldReset ?? ((string) $this->option('reset') === '1');

    if ($shouldReset) {
        Schema::disableForeignKeyConstraints();

        if (Schema::hasTable('booking_details')) {
            DB::table('booking_details')->truncate();
        }
        if (Schema::hasTable('bookings')) {
            DB::table('bookings')->truncate();
        }
        if (Schema::hasTable('jadwals')) {
            DB::table('jadwals')->truncate();
        }

        Schema::enableForeignKeyConstraints();
        $this->info('Data jadwal/booking lama dibersihkan.');
    }

    $this->call('db:seed', [
        '--class' => WeekDataSeeder::class,
        '--force' => true,
    ]);
})->purpose('Generate data event + jadwal untuk 7 hari ke depan');

Artisan::command('app:reset-events', function () {
    Schema::disableForeignKeyConstraints();

    // Dependent data first
    if (Schema::hasTable('booking_details')) {
        DB::table('booking_details')->truncate();
    }
    if (Schema::hasTable('bookings')) {
        DB::table('bookings')->truncate();
    }
    if (Schema::hasTable('jadwals')) {
        DB::table('jadwals')->truncate();
    }

    // Related tables that reference events
    if (Schema::hasTable('reviews')) {
        DB::table('reviews')->truncate();
    }
    if (Schema::hasTable('wishlists')) {
        DB::table('wishlists')->truncate();
    }

    if (Schema::hasTable('events')) {
        DB::table('events')->truncate();
    }

    Schema::enableForeignKeyConstraints();

    $this->info('Semua event + data terkait sudah dihapus.');
    $this->info('Menjalankan WeekDataSeeder untuk membuat ulang data...');

    $this->call('db:seed', [
        '--class' => WeekDataSeeder::class,
        '--force' => true,
    ]);

    $this->info('Selesai.');
})->purpose('Hapus semua events lalu seed ulang (WeekDataSeeder)');

Schedule::command('booking:expire-overdue --hours=24')
    ->everyTenMinutes()
    ->withoutOverlapping()
    ->runInBackground();

Schedule::command('app:seed-week --reset=1')
    ->weeklyOn(1, '01:30')
    ->withoutOverlapping()
    ->runInBackground();

Artisan::command('app:sync-public-uploads-to-storage', function () {
    $legacyRoot = public_path('uploads');
    $targetDisk = Storage::disk('public');

    if (!is_dir($legacyRoot)) {
        $this->info('Folder public/uploads tidak ditemukan. Tidak ada yang disalin.');
        return;
    }

    $iterator = new \RecursiveIteratorIterator(
        new \RecursiveDirectoryIterator($legacyRoot, \FilesystemIterator::SKIP_DOTS)
    );

    $copied = 0;

    foreach ($iterator as $fileInfo) {
        if (!$fileInfo->isFile()) {
            continue;
        }

        $absolutePath = $fileInfo->getPathname();
        $relativePath = str_replace('\\', '/', substr($absolutePath, strlen(public_path()) + 1));

        if (!$targetDisk->exists($relativePath)) {
            $stream = fopen($absolutePath, 'rb');
            if ($stream !== false) {
                $targetDisk->writeStream($relativePath, $stream);
                fclose($stream);
                $copied++;
            }
        }
    }

    $this->info("Sinkronisasi selesai. File tersalin: {$copied}.");
    $this->info('Upload baru tetap akan memakai storage/app/public, sedangkan file lama di public/uploads tetap aman sebagai fallback.');
})->purpose('Salin legacy public/uploads ke storage/app/public agar konsisten dengan storage:link');
