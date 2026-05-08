<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Event;
use App\Models\Jadwal;
use App\Models\Studio;
use App\Models\Venue;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class CinemaSeeder extends Seeder
{
    public function run(): void
    {
        // Reset existing event data to avoid stale schedules.
        Jadwal::query()->delete();
        Event::query()->delete();

        $adminId = null;
        if (Schema::hasColumn('events', 'admin_id')) {
            $owner = Admin::query()->where('is_owner', true)->first();
            $adminId = $owner?->id ?? Admin::query()->value('id');
        }

        $posterPool = [
            asset('images/preview/citynight.svg'),
            asset('images/preview/crowd.svg'),
            asset('images/preview/spotlight.svg'),
            asset('images/preview/video-cover.svg'),
        ];

        $events = [
            [
                'judul' => 'Cosplay Matsuri Nusantara',
                'genre' => 'Cosplay & Komunitas',
                'durasi' => 300,
                'rating' => 'SU',
                'deskripsi' => 'Festival cosplay dengan parade kostum, kompetisi karakter, photobooth, dan sesi meet komunitas.',
                'poster' => $posterPool[0],
            ],
            [
                'judul' => 'Wedding Expo Elegance 2026',
                'genre' => 'Pernikahan & Expo',
                'durasi' => 360,
                'rating' => 'SU',
                'deskripsi' => 'Pameran vendor pernikahan, dekorasi, bridal showcase, dan konsultasi paket resepsi.',
                'poster' => $posterPool[1],
                'invitation_password' => 'Wedding2026!',
            ],
            [
                'judul' => 'Konser Akustik Senja',
                'genre' => 'Musik',
                'durasi' => 150,
                'rating' => 'SU',
                'deskripsi' => 'Konser intimate dengan format duduk, dua sesi penampilan, dan intermission singkat.',
                'poster' => $posterPool[2],
            ],
            [
                'judul' => 'Seminar Digital Creator Summit',
                'genre' => 'Seminar',
                'durasi' => 240,
                'rating' => 'SU',
                'deskripsi' => 'Seminar kreator digital dengan topik branding, monetisasi, dan strategi pertumbuhan audiens.',
                'poster' => $posterPool[3],
            ],
            [
                'judul' => 'Stand Up Comedy Jumat Malam',
                'genre' => 'Komedi',
                'durasi' => 120,
                'rating' => '17+',
                'deskripsi' => 'Pertunjukan stand up comedy dengan line-up komika lokal dan nasional.',
                'poster' => $posterPool[0],
            ],
            [
                'judul' => 'Workshop Fashion Styling Intensive',
                'genre' => 'Workshop',
                'durasi' => 180,
                'rating' => 'SU',
                'deskripsi' => 'Pelatihan intensif styling, personal branding visual, dan praktik membuat konsep lookbook.',
                'poster' => $posterPool[1],
            ],
            [
                'judul' => 'Festival Kuliner Malam Kota',
                'genre' => 'Kuliner',
                'durasi' => 300,
                'rating' => 'SU',
                'deskripsi' => 'Festival kuliner dengan tenant makanan pilihan, live music, dan area food tasting.',
                'poster' => $posterPool[2],
            ],
            [
                'judul' => 'Esports Community Clash',
                'genre' => 'Esports',
                'durasi' => 210,
                'rating' => '13+',
                'deskripsi' => 'Turnamen komunitas dengan babak penyisihan, grand final, dan sesi fan interaction.',
                'poster' => $posterPool[3],
            ],
        ];

        $eventModels = [];
        foreach ($events as $event) {
            if ($adminId) {
                $event['admin_id'] = $adminId;
            }
            $eventModels[] = Event::updateOrCreate(
                ['judul' => $event['judul']],
                $event + ['is_active' => true]
            );
        }

        $venues = [
            [
                'nama' => 'Jogja Creative Hall',
                'kota' => 'Yogyakarta',
                'alamat' => 'Jl. Malioboro No. 123',
                'latitude' => -7.7929,
                'longitude' => 110.3657,
            ],
            [
                'nama' => 'Solo Event Arena',
                'kota' => 'Surakarta',
                'alamat' => 'Jl. Slamet Riyadi No. 88',
                'latitude' => -7.5696,
                'longitude' => 110.8181,
            ],
            [
                'nama' => 'Semarang Convention Center',
                'kota' => 'Semarang',
                'alamat' => 'Jl. Pandanaran No. 45',
                'latitude' => -6.9667,
                'longitude' => 110.4167,
            ],
            [
                'nama' => 'Bandung Expo Hub',
                'kota' => 'Bandung',
                'alamat' => 'Jl. Asia Afrika No. 15',
                'latitude' => -6.9217,
                'longitude' => 107.6071,
            ],
            [
                'nama' => 'Jakarta Grand Hall',
                'kota' => 'Jakarta',
                'alamat' => 'Jl. Jend. Sudirman No. 8',
                'latitude' => -6.2146,
                'longitude' => 106.8451,
            ],
        ];

        $venueModels = [];
        foreach ($venues as $venue) {
            $venueModels[] = Venue::updateOrCreate(
                ['nama' => $venue['nama']],
                $venue + ['is_active' => true]
            );
        }

        $studioTemplates = [
            ['nama' => 'Hall Utama', 'keterangan' => 'Area utama untuk event besar, konser, seminar, atau expo'],
            ['nama' => 'Ballroom A', 'keterangan' => 'Ruang fleksibel untuk workshop, showcase, atau acara komunitas'],
            ['nama' => 'Panggung Outdoor', 'keterangan' => 'Area panggung terbuka untuk festival, hiburan, dan gathering'],
        ];

        $studios = [];
        foreach ($venueModels as $venue) {
            $limit = $venue->nama === 'Semarang Convention Center' ? 2 : 3;
            for ($i = 0; $i < $limit; $i++) {
                $template = $studioTemplates[$i];
                $studios[] = Studio::updateOrCreate(
                    ['venue_id' => $venue->id, 'nama' => $template['nama']],
                    ['keterangan' => $template['keterangan']]
                );
            }
        }

        // Normalize existing stage names based on keterangan
        Studio::where('keterangan', 'like', '%utama%')
            ->update(['nama' => 'Hall Utama']);

        Studio::where('keterangan', 'like', '%fleksibel%')
            ->update(['nama' => 'Ballroom A']);

        Studio::where('keterangan', 'like', '%terbuka%')
            ->update(['nama' => 'Panggung Outdoor']);

        $startDate = Carbon::today();
        $days = 7;
        $eventCount = count($eventModels);
        $studioByVenue = collect($studios)->groupBy(fn ($studio) => (int) $studio->venue_id);

        $weekdaySlots = ['18:30', '21:00'];
        $weekendSlots = ['15:30', '18:30', '21:00'];
        $minGapMinutes = 60;
        $dayEndTime = '22:00';
        $usedStartTimesByDate = [];

        $seedEventIds = collect($eventModels)->pluck('id');
        
        // Use event_id since the column was renamed in migration
        Jadwal::whereIn('event_id', $seedEventIds)
            ->whereDate('tanggal', '>=', $startDate->toDateString())
            ->whereDoesntHave('pemesanans')
            ->delete();

        for ($d = 0; $d < $days; $d++) {
            $tanggal = $startDate->copy()->addDays($d);
            $dateKey = $tanggal->toDateString();
            if (!isset($usedStartTimesByDate[$dateKey])) {
                $usedStartTimesByDate[$dateKey] = [];
            }

            $dayEnd = Carbon::parse($dateKey . ' ' . $dayEndTime);
            $slots = in_array($tanggal->dayOfWeek, [Carbon::SATURDAY, Carbon::SUNDAY], true)
                ? $weekendSlots
                : $weekdaySlots;

            foreach ($eventModels as $eventIndex => $event) {
                // Satu event per hari hanya tampil di satu kota agar jadwal tetap realistis.
                $venue = $venueModels[($eventIndex + $d) % count($venueModels)];
                $venueStudios = $studioByVenue->get((int) $venue->id, collect())->values();
                if ($venueStudios->isEmpty()) {
                    continue;
                }

                $studio = $venueStudios[($eventIndex + $d) % $venueStudios->count()];
                $basePrice = 50000 + (($eventIndex + $d) % 4) * 10000;

                $lastEnd = null;
                foreach ($slots as $slotIndex => $slot) {
                    $startTime = Carbon::parse($dateKey . ' ' . $slot);
                    if ($lastEnd) {
                        $minStart = $lastEnd->copy()->addMinutes($minGapMinutes);
                        if ($startTime->lt($minStart)) {
                            $startTime = $minStart;
                        }
                    }

                    $startTime = $this->roundUpToHalfHour($startTime);
                    $startTime = $this->findNextAvailableStartTime(
                        $startTime,
                        $dayEnd,
                        $usedStartTimesByDate[$dateKey]
                    );

                    if (!$startTime) {
                        break;
                    }

                    $endTime = $startTime->copy()->addMinutes((int) $event->durasi);
                    if ($endTime->gt($dayEnd)) {
                        break;
                    }

                    $harga = $basePrice + ($slotIndex === 2 ? 5000 : 0);

                    // Use event_id instead of film_id
                    Jadwal::updateOrCreate(
                        [
                            'event_id' => $event->id,
                            'studio_id' => $studio->id,
                            'tanggal' => $tanggal->toDateString(),
                            'jam_mulai' => $startTime->format('H:i:s'),
                        ],
                        [
                            'jam_selesai' => $endTime->format('H:i:s'),
                            'harga_tiket' => $harga,
                            'max_tiket_regular' => 120,
                        ]
                    );

                    $usedStartTimesByDate[$dateKey][$startTime->format('H:i')] = true;
                    $lastEnd = $endTime;
                }
            }
        }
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
