<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Venue;
use App\Models\Studio;
use App\Models\Event;
use App\Models\Jadwal;
use App\Models\User;
use App\Models\Pemesanan;
use App\Models\DetailPemesanan;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class WeekDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Membuat data untuk seminggu ke depan...');

        // Reset data event dan jadwal agar tidak ada jadwal terlalu mepet dari data lama.
        DetailPemesanan::query()->delete();
        Pemesanan::query()->delete();
        Jadwal::query()->delete();
        Event::query()->delete();
        
        $adminId = null;
        if (Schema::hasColumn('events', 'admin_id')) {
            $owner = Admin::query()->where('is_owner', true)->first();
            $adminId = $owner?->id ?? Admin::query()->value('id');
        }

        // 1. Buat Venues (Lokasi Event)
        $venues = array(
            array('nama' => 'Jakarta Convention Center', 'kota' => 'Jakarta', 'alamat' => 'Jl. Jend. Gatot Subroto, Jakarta', 'latitude' => -6.2146, 'longitude' => 106.8000, 'is_active' => true),
            array('nama' => 'ICE BSD', 'kota' => 'Tangerang', 'alamat' => 'Jl. BSD Grand Boulevard, Tangerang', 'latitude' => -6.2984, 'longitude' => 106.6370, 'is_active' => true),
            array('nama' => 'Gedung Serbaguna Bandung', 'kota' => 'Bandung', 'alamat' => 'Jl. Merdeka No. 10, Bandung', 'latitude' => -6.9175, 'longitude' => 107.6191, 'is_active' => true),
        );

        foreach ($venues as $venueData) {
            Venue::updateOrCreate(array('nama' => $venueData['nama']), $venueData);
        }
        $this->command->info('✓ Venues created: ' . Venue::count());

        // 2. Buat Studios/Stages
        $venueJakarta = Venue::where('kota', 'Jakarta')->first();
        $venueTangerang = Venue::where('kota', 'Tangerang')->first();
        $venueBandung = Venue::where('kota', 'Bandung')->first();

        $studios = array(
            array('venue_id' => $venueJakarta->id, 'nama' => 'Main Hall A', 'keterangan' => 'Kapasitas 5000 orang'),
            array('venue_id' => $venueJakarta->id, 'nama' => 'Hall B', 'keterangan' => 'Kapasitas 2000 orang'),
            array('venue_id' => $venueTangerang->id, 'nama' => 'Exhibition Hall 1', 'keterangan' => 'Kapasitas 3000 orang'),
            array('venue_id' => $venueTangerang->id, 'nama' => 'Theater Room', 'keterangan' => 'Kapasitas 800 orang'),
            array('venue_id' => $venueBandung->id, 'nama' => 'Grand Ballroom', 'keterangan' => 'Kapasitas 1500 orang'),
        );

        foreach ($studios as $studioData) {
            Studio::updateOrCreate(
                array('venue_id' => $studioData['venue_id'], 'nama' => $studioData['nama']),
                $studioData
            );
        }
        $this->command->info('✓ Studios created: ' . Studio::count());

        // 3. Buat Events
        $posterPool = array(
            asset('images/preview/citynight.svg'),
            asset('images/preview/crowd.svg'),
            asset('images/preview/spotlight.svg'),
            asset('images/preview/video-cover.svg'),
        );

        $events = array(
            array('judul' => 'Cosplay Matsuri Nusantara', 'genre' => 'Cosplay & Komunitas', 'durasi' => 300, 'rating' => 'SU', 'deskripsi' => 'Festival cosplay dengan parade kostum, kompetisi karakter, photobooth, dan sesi meet komunitas.', 'is_active' => true, 'poster' => $posterPool[0]),
            array('judul' => 'Wedding Expo Elegance 2026', 'genre' => 'Pernikahan & Expo', 'durasi' => 360, 'rating' => 'SU', 'deskripsi' => 'Pameran vendor pernikahan, dekorasi, bridal showcase, dan konsultasi paket resepsi.', 'is_active' => true, 'poster' => $posterPool[1], 'invitation_password' => 'Wedding2026!'),
            array('judul' => 'Stand Up Comedy Jumat Malam', 'genre' => 'Komedi', 'durasi' => 120, 'rating' => '17+', 'deskripsi' => 'Line-up komika lokal dan nasional, set 12-15 menit, intermission 15 menit.', 'is_active' => true, 'poster' => $posterPool[2]),
            array('judul' => 'Tech & Startup Expo Showcase', 'genre' => 'Teknologi', 'durasi' => 360, 'rating' => 'SU', 'deskripsi' => 'Pameran teknologi dengan demo produk, booth startup, dan sesi networking.', 'is_active' => true, 'poster' => $posterPool[3]),
            array('judul' => 'Workshop Fashion Styling Intensive', 'genre' => 'Workshop', 'durasi' => 240, 'rating' => 'SU', 'deskripsi' => 'Kelas intensif styling, personal branding visual, dan praktik membuat konsep lookbook.', 'is_active' => true, 'poster' => $posterPool[0]),
            array('judul' => 'Konser Akustik Senja', 'genre' => 'Musik', 'durasi' => 150, 'rating' => 'SU', 'deskripsi' => 'Pertunjukan musik intimate dengan dua sesi utama dan intermission singkat.', 'is_active' => true, 'poster' => $posterPool[1]),
            array('judul' => 'Festival Kuliner Malam Kota', 'genre' => 'Kuliner', 'durasi' => 240, 'rating' => 'SU', 'deskripsi' => 'Festival kuliner dengan tenant pilihan, live music, dan area food tasting.', 'is_active' => true, 'poster' => $posterPool[2]),
        );

        foreach ($events as $eventData) {
            $payload = $eventData;
            if ($adminId) {
                $payload['admin_id'] = $adminId;
            }
            Event::updateOrCreate(array('judul' => $eventData['judul']), $payload);
        }
        $this->command->info('✓ Events created: ' . Event::count());

        // 4. Buat Jadwal untuk seminggu ke depan
        $startDate = Carbon::now()->startOfDay();
        $studios = Studio::all();
        $events = Event::all();

        $jadwalCount = 0;
        $usedStartTimesByDate = [];
        $minGapMinutes = 60;
        $dayStartTime = '10:00';
        $dayEndTime = '22:00';

        for ($day = 0; $day < 7; $day++) {
            $currentDate = $startDate->copy()->addDays($day);
            $dateKey = $currentDate->toDateString();
            if (!isset($usedStartTimesByDate[$dateKey])) {
                $usedStartTimesByDate[$dateKey] = [];
            }

            $dayStart = Carbon::parse($dateKey . ' ' . $dayStartTime);
            $dayEnd = Carbon::parse($dateKey . ' ' . $dayEndTime);

            foreach ($studios as $studioIndex => $studio) {
                $numEvents = in_array($currentDate->dayOfWeek, [Carbon::SATURDAY, Carbon::SUNDAY], true) ? 3 : 2;
                $currentStart = $dayStart->copy()->addMinutes(($studioIndex % 3) * 30);

                for ($i = 0; $i < $numEvents; $i++) {
                    $eventIndex = ($day + $studioIndex + $i) % max(1, $events->count());
                    $event = $events[$eventIndex];

                    $currentStart = $this->roundUpToHalfHour($currentStart);
                    $currentStart = $this->findNextAvailableStartTime(
                        $currentStart,
                        $dayEnd,
                        $usedStartTimesByDate[$dateKey]
                    );

                    if (!$currentStart) {
                        break;
                    }

                    $endTime = $currentStart->copy()->addMinutes((int) $event->durasi);
                    if ($endTime->gt($dayEnd)) {
                        break;
                    }

                    Jadwal::create(array(
                        'event_id' => $event->id,
                        'studio_id' => $studio->id,
                        'tanggal' => $currentDate->toDateString(),
                        'jam_mulai' => $currentStart->format('H:i'),
                        'jam_selesai' => $endTime->format('H:i'),
                        'harga_tiket' => rand(150000, 500000),
                        'max_tiket_regular' => rand(100, 500),
                    ));

                    $usedStartTimesByDate[$dateKey][$currentStart->format('H:i')] = true;
                    $jadwalCount++;
                    $currentStart = $endTime->copy()->addMinutes($minGapMinutes);
                }
            }
        }
        $this->command->info('✓ Jadwals created: ' . $jadwalCount);

        // 5. Buat Users
        $users = array(
            array('name' => 'Budi Santoso', 'email' => 'budi@example.com'),
            array('name' => 'Ani Wijaya', 'email' => 'ani@example.com'),
            array('name' => 'Dedi Kurniawan', 'email' => 'dedi@example.com'),
            array('name' => 'Siti Rahayu', 'email' => 'siti@example.com'),
            array('name' => 'Rudi Hartono', 'email' => 'rudi@example.com'),
        );

        foreach ($users as $userData) {
            User::updateOrCreate(
                array('email' => $userData['email']),
                array_merge($userData, array('password' => Hash::make('password123')))
            );
        }
        $this->command->info('✓ Users created: ' . User::count());

        // 6. Buat Pemesanan/Bookings
        $jadwals = Jadwal::inRandomOrder()->limit(20)->get();
        $users = User::all();
        $statuses = array('pending', 'confirmed', 'paid', 'cancelled');
        
        foreach ($jadwals as $jadwal) {
            $user = $users->random();
            $jumlahTiket = rand(1, 4);
            $hargaPerTiket = $jadwal->harga_tiket;
            $totalHarga = $jumlahTiket * $hargaPerTiket;
            
            $pemesanan = Pemesanan::create(array(
                'user_id' => $user->id,
                'jadwal_id' => $jadwal->id,
                'nama_pemesan' => $user->name,
                'no_hp' => '081234567890',
                'total_tiket' => $jumlahTiket,
                'total_harga' => $totalHarga,
                'status' => $statuses[array_rand($statuses)],
            ));

            for ($i = 0; $i < $jumlahTiket; $i++) {
                DetailPemesanan::create(array(
                    'pemesanan_id' => $pemesanan->id,
                    'jadwal_id' => $jadwal->id,
                    'harga' => $hargaPerTiket,
                    'kelas' => 'regular',
                ));
            }
        }
        $this->command->info('✓ Bookings created: ' . Pemesanan::count());
        $this->command->info('✓ Booking details created: ' . DetailPemesanan::count());

        $this->command->info('');
        $this->command->info('🎉 Data untuk seminggu ke depan berhasil dibuat!');
        $this->command->info('📊 Ringkasan:');
        $this->command->info('   - Venues: ' . Venue::count());
        $this->command->info('   - Studios: ' . Studio::count());
        $this->command->info('   - Events: ' . Event::count());
        $this->command->info('   - Jadwals: ' . Jadwal::count());
        $this->command->info('   - Users: ' . User::count());
        $this->command->info('   - Bookings: ' . Pemesanan::count());
    }

    private function roundUpToHalfHour(Carbon $time): Carbon
    {
        $rounded = $time->copy()->second(0);
        $minute = (int) $rounded->minute;

        if ($minute === 0 || $minute === 30) {
            return $rounded;
        }

        if ($minute < 30) {
            return $rounded->minute(30);
        }

        return $rounded->addHour()->minute(0);
    }

    private function findNextAvailableStartTime(Carbon $start, Carbon $dayEnd, array $usedStartTimes): ?Carbon
    {
        $candidate = $start->copy();
        while ($candidate->lte($dayEnd)) {
            $key = $candidate->format('H:i');
            if (!isset($usedStartTimes[$key])) {
                return $candidate;
            }
            $candidate->addMinutes(30);
        }

        return null;
    }
}
