<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\AppSetting;
use App\Models\DetailPemesanan;
use App\Models\Event;
use App\Models\Jadwal;
use App\Models\Pemesanan;
use App\Models\Studio;
use App\Models\User;
use App\Models\Venue;
use App\Models\Wishlist;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Contracts\User as SocialiteUser;
use Laravel\Socialite\Facades\Socialite;
use Mockery;
use Tests\TestCase;

class AppSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_load(): void
    {
        $this->seedUpcomingEvent();

        $this->get('/')
            ->assertOk();

        $this->get('/showtimes')
            ->assertOk();

        $this->get(route('public.policies'))
            ->assertOk()
            ->assertSeeText('Kebijakan Privasi')
            ->assertSeeText('Syarat')
            ->assertSeeText('Ketentuan');

        $this->get('/search/suggestions?q=ev')
            ->assertOk();
    }

    public function test_admin_can_create_event(): void
    {
        $admin = Admin::create([
            'name' => 'Admin Tester',
            'email' => 'admin-smoke@example.com',
            'password' => Hash::make('password123'),
            'is_owner' => true,
            'is_approved' => true,
            'approved_at' => now(),
        ]);

        $response = $this->actingAs($admin, 'admin')->post(route('admin.events.store'), [
            'judul' => 'Smoke Test Event',
            'genre' => 'Testing',
            'durasi' => 120,
            'rating' => 'SU',
            'deskripsi' => 'Event untuk smoke test',
            'poster' => UploadedFile::fake()->image('poster.jpg'),
            'is_active' => 1,
            'ticket_template' => 'classic',
            'ticket_primary_color' => '#2563eb',
            'ticket_secondary_color' => '#0ea5e9',
            'ticket_accent_color' => '#60a5fa',
            'ticket_text_color' => '#ffffff',
        ]);

        $response->assertRedirect(route('admin.events.index'));
        $this->assertDatabaseHas('events', [
            'judul' => 'Smoke Test Event',
            'admin_id' => $admin->id,
        ]);

        $event = Event::where('judul', 'Smoke Test Event')->firstOrFail();
        $this->assertNotNull($event->poster);
        $this->assertStringStartsWith('uploads/posters/', $event->poster);
        $this->assertStringContainsString('/uploads/posters/', (string) $event->poster_url);
    }

    public function test_user_dashboard_hides_finished_events_but_wishlist_can_keep_them(): void
    {
        $user = User::create([
            'name' => 'User Tester',
            'email' => 'user-smoke@example.com',
            'password' => Hash::make('password123'),
        ]);

        $upcoming = Event::create([
            'judul' => 'Upcoming Event',
            'genre' => 'Music',
            'durasi' => 90,
            'is_active' => true,
        ]);

        $finished = Event::create([
            'judul' => 'Finished Event',
            'genre' => 'Music',
            'durasi' => 90,
            'is_active' => true,
        ]);

        $venue = Venue::create([
            'nama' => 'Venue Test',
            'kota' => 'Bandung',
            'alamat' => 'Jl. Test 123',
            'latitude' => -6.9,
            'longitude' => 107.6,
            'is_active' => true,
        ]);

        $studio = Studio::create([
            'venue_id' => $venue->id,
            'nama' => 'Studio A',
        ]);

        Jadwal::create([
            'event_id' => $upcoming->id,
            'studio_id' => $studio->id,
            'tanggal' => Carbon::tomorrow()->toDateString(),
            'jam_mulai' => '19:00:00',
            'harga_tiket' => 50000,
            'max_tiket_regular' => 100,
        ]);

        Jadwal::create([
            'event_id' => $finished->id,
            'studio_id' => $studio->id,
            'tanggal' => Carbon::yesterday()->toDateString(),
            'jam_mulai' => '10:00:00',
            'harga_tiket' => 50000,
            'max_tiket_regular' => 100,
        ]);

        Wishlist::create([
            'user_id' => $user->id,
            'event_id' => $finished->id,
        ]);

        $this->actingAs($user)
            ->get(route('user.dashboard'))
            ->assertOk()
            ->assertSee('Upcoming Event')
            ->assertDontSee('Finished Event');

        $this->actingAs($user)
            ->get(route('user.wishlists.index'))
            ->assertOk()
            ->assertSee('Finished Event');
    }

    public function test_user_can_resubmit_payment_proof_after_admin_rejection(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('password123'),
        ]);

        $admin = Admin::create([
            'name' => 'Admin Payment Tester',
            'email' => 'admin-payment@example.com',
            'password' => Hash::make('password123'),
            'is_owner' => true,
            'is_approved' => true,
            'approved_at' => now(),
        ]);

        $event = Event::create([
            'judul' => 'Payment Flow Event',
            'genre' => 'Testing',
            'durasi' => 120,
            'rating' => 'SU',
            'deskripsi' => 'Event untuk tes alur pembayaran',
            'is_active' => true,
            'admin_id' => $admin->id,
        ]);

        $venue = Venue::factory()->create([
            'is_active' => true,
        ]);

        $studio = Studio::factory()->create([
            'venue_id' => $venue->id,
        ]);

        $jadwal = Jadwal::create([
            'event_id' => $event->id,
            'studio_id' => $studio->id,
            'tanggal' => Carbon::tomorrow()->toDateString(),
            'jam_mulai' => '19:00:00',
            'harga_tiket' => 150000,
            'max_tiket_regular' => 100,
        ]);

        $booking = Pemesanan::create([
            'user_id' => $user->id,
            'jadwal_id' => $jadwal->id,
            'nama_pemesan' => 'Payment User',
            'no_hp' => '081234567890',
            'total_tiket' => 1,
            'total_harga' => 150000,
            'status' => 'pending',
        ]);

        DetailPemesanan::create([
            'pemesanan_id' => $booking->id,
            'jadwal_id' => $jadwal->id,
            'kelas' => 'Regular',
            'harga' => 150000,
        ]);

        $submitResponse = $this->actingAs($user)
            ->post(route('user.bookings.pay.confirm', $booking), [
                'payment_method' => 'dana',
                'payment_reference' => 'DANA-REF-001',
                'payment_proof' => UploadedFile::fake()->image('proof-first.jpg'),
            ]);

        $submitResponse
            ->assertRedirect(route('user.bookings.show', $booking))
            ->assertSessionHas('success');

        $booking->refresh();
        $this->assertSame('pending', strtolower((string) $booking->status));
        $this->assertSame('pending', strtolower((string) $booking->verification_status));
        $this->assertSame('dana', $booking->payment_method);
        $this->assertNotNull($booking->payment_proof_path);
        $this->assertStringStartsWith('uploads/payment-proofs/', (string) $booking->payment_proof_path);

        $firstProofPath = $booking->payment_proof_path;

        $rejectResponse = $this->actingAs($admin, 'admin')
            ->patch(route('admin.pemesanans.verify.reject', $booking), [
                'verification_note' => 'Bukti kurang jelas, mohon unggah ulang.',
            ]);

        $rejectResponse
            ->assertRedirect()
            ->assertSessionHas('success');

        $booking->refresh();
        $this->assertSame('pending', strtolower((string) $booking->status));
        $this->assertSame('rejected', strtolower((string) $booking->verification_status));
        $this->assertSame('Bukti kurang jelas, mohon unggah ulang.', $booking->verification_note);

        $resubmitResponse = $this->actingAs($user)
            ->post(route('user.bookings.pay.confirm', $booking), [
                'payment_method' => 'gopay',
                'payment_reference' => 'GOPAY-REF-002',
                'payment_proof' => UploadedFile::fake()->image('proof-second.jpg'),
            ]);

        $resubmitResponse
            ->assertRedirect(route('user.bookings.show', $booking))
            ->assertSessionHas('success');

        $booking->refresh();
        $this->assertSame('pending', strtolower((string) $booking->status));
        $this->assertSame('pending', strtolower((string) $booking->verification_status));
        $this->assertNull($booking->verification_note);
        $this->assertSame('gopay', $booking->payment_method);
        $this->assertSame('GOPAY-REF-002', $booking->payment_reference);
        $this->assertNotSame($firstProofPath, $booking->payment_proof_path);
    }

    public function test_admin_can_update_payment_settings(): void
    {
        $admin = Admin::create([
            'name' => 'Admin Settings Tester',
            'email' => 'admin-settings@example.com',
            'password' => Hash::make('password123'),
            'is_owner' => true,
            'is_approved' => true,
            'approved_at' => now(),
        ]);

        $response = $this->actingAs($admin, 'admin')
            ->patch(route('admin.settings.payment.update'), [
                'payment_dana_name' => 'Eventix DANA Official',
                'payment_dana_number' => '081200001111',
                'payment_gopay_name' => 'Eventix GoPay Official',
                'payment_gopay_number' => '081200002222',
                'payment_shopeepay_name' => 'Eventix ShopeePay Official',
                'payment_shopeepay_number' => '081200003333',
                'payment_bank_name' => 'PT Eventix Maju',
                'payment_bank_number' => 'BCA 999000111',
                'payment_bank_note' => 'Cantumkan nama pemesan saat transfer.',
            ]);

        $response
            ->assertRedirect(route('admin.settings.payment.edit'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('app_settings', [
            'key' => 'payment_dana_number',
            'value' => '081200001111',
        ]);
        $this->assertDatabaseHas('app_settings', [
            'key' => 'payment_bank_number',
            'value' => 'BCA 999000111',
        ]);

        $settings = AppSetting::getValues([
            'payment_dana_name' => '',
            'payment_dana_number' => '',
            'payment_gopay_name' => '',
            'payment_gopay_number' => '',
            'payment_shopeepay_name' => '',
            'payment_shopeepay_number' => '',
            'payment_bank_name' => '',
            'payment_bank_number' => '',
            'payment_bank_note' => '',
        ]);

        $this->assertSame('Eventix DANA Official', $settings['payment_dana_name']);
        $this->assertSame('081200001111', $settings['payment_dana_number']);
        $this->assertSame('PT Eventix Maju', $settings['payment_bank_name']);
    }

    public function test_google_redirect_route_sends_user_to_provider(): void
    {
        $providerResponse = redirect('https://accounts.google.com/o/oauth2/auth');

        Socialite::shouldReceive('driver')
            ->once()
            ->with('google')
            ->andReturnSelf();

        Socialite::shouldReceive('redirect')
            ->once()
            ->andReturn($providerResponse);

        $response = $this->get(route('user.google.redirect'));

        $response->assertRedirect('https://accounts.google.com/o/oauth2/auth');
    }

    public function test_google_callback_creates_and_logs_in_user(): void
    {
        $socialiteUser = Mockery::mock(SocialiteUser::class);
        $socialiteUser->shouldReceive('getEmail')->andReturn('google-user@example.com');
        $socialiteUser->shouldReceive('getName')->andReturn('Google Test User');
        $socialiteUser->shouldReceive('getNickname')->andReturn('gtester');

        Socialite::shouldReceive('driver')
            ->once()
            ->with('google')
            ->andReturnSelf();

        Socialite::shouldReceive('user')
            ->once()
            ->andReturn($socialiteUser);

        $response = $this->get(route('user.google.callback'));

        $response->assertRedirect(route('user.dashboard'));
        $this->assertAuthenticatedAs(User::where('email', 'google-user@example.com')->first(), 'web');
        $this->assertDatabaseHas('users', [
            'email' => 'google-user@example.com',
            'name' => 'Google Test User',
        ]);
    }

    public function test_authenticated_user_and_admin_pages_load(): void
    {
        [
            'user' => $user,
            'admin' => $admin,
            'event' => $event,
            'jadwal' => $jadwal,
            'booking' => $booking,
        ] = $this->createAuthenticatedFixture();

        $this->actingAs($user)
            ->get(route('user.dashboard'))
            ->assertOk()
            ->assertSee($event->judul);

        $this->actingAs($user)
            ->get(route('user.bookings.create', ['event_id' => $event->id, 'jadwal_id' => $jadwal->id]))
            ->assertOk()
            ->assertSee($event->judul);

        $this->actingAs($user)
            ->get(route('user.bookings.pay', $booking))
            ->assertOk()
            ->assertSee('Pilih Metode Pembayaran');

        $this->actingAs($admin, 'admin')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee($event->judul);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.pemesanans.index'))
            ->assertOk()
            ->assertSee('Fixture User');

        $this->actingAs($admin, 'admin')
            ->get(route('admin.pemesanans.show', $booking))
            ->assertOk()
            ->assertSee('Ringkasan Pembayaran')
            ->assertSee('QR Ticket');

        $this->actingAs($admin, 'admin')
            ->get(route('admin.events.index'))
            ->assertOk()
            ->assertSee('Owner Event');

        $this->actingAs($admin, 'admin')
            ->get(route('admin.events.show', $event))
            ->assertOk()
            ->assertSee('Sesi Mendatang')
            ->assertSee($event->judul);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.jadwals.index'))
            ->assertOk()
            ->assertSee('Hari Aktif')
            ->assertSee('Total Sesi');
    }

    public function test_admin_notification_send_uses_mail_channel(): void
    {
        Notification::fake();

        $sender = Admin::create([
            'name' => 'Mailer Admin',
            'email' => 'mailer-admin@example.com',
            'password' => Hash::make('password123'),
            'is_owner' => true,
            'is_approved' => true,
            'approved_at' => now(),
        ]);

        $recipientAdmin = Admin::create([
            'name' => 'Event Admin',
            'email' => 'event-admin@example.com',
            'password' => Hash::make('password123'),
            'is_owner' => false,
            'is_approved' => true,
            'approved_at' => now(),
        ]);

        $user = User::factory()->create([
            'email' => 'mailer-user@example.com',
        ]);

        $response = $this->actingAs($sender, 'admin')
            ->post(route('admin.notifications.send'), [
                'category' => 'issue',
                'audience' => 'all_accounts',
                'title' => 'Update Sistem',
                'message' => 'Silakan cek perubahan jadwal terbaru.',
            ]);

        $response
            ->assertRedirect(route('admin.notifications.create'))
            ->assertSessionHas('success');

        Notification::assertSentTo(
            $user,
            \App\Notifications\SystemNotification::class,
            function ($notification, array $channels) {
                return in_array('mail', $channels, true) && !in_array('database', $channels, true);
            }
        );

        Notification::assertSentTo(
            $recipientAdmin,
            \App\Notifications\SystemNotification::class,
            function ($notification, array $channels) {
                return in_array('mail', $channels, true) && !in_array('database', $channels, true);
            }
        );
    }

    private function seedUpcomingEvent(): void
    {
        $event = Event::create([
            'judul' => 'Landing Event',
            'genre' => 'Conference',
            'durasi' => 100,
            'is_active' => true,
        ]);

        $venue = Venue::create([
            'nama' => 'Venue Landing',
            'kota' => 'Jakarta',
            'alamat' => 'Jl. Demo',
            'latitude' => -6.2,
            'longitude' => 106.8,
            'is_active' => true,
        ]);

        $studio = Studio::create([
            'venue_id' => $venue->id,
            'nama' => 'Hall 1',
        ]);

        Jadwal::create([
            'event_id' => $event->id,
            'studio_id' => $studio->id,
            'tanggal' => Carbon::tomorrow()->toDateString(),
            'jam_mulai' => '18:00:00',
            'harga_tiket' => 75000,
            'max_tiket_regular' => 120,
        ]);
    }

    private function createAuthenticatedFixture(): array
    {
        $user = User::factory()->create([
            'name' => 'Fixture User',
            'email' => 'fixture-user@example.com',
            'password' => Hash::make('password123'),
        ]);

        $admin = Admin::create([
            'name' => 'Fixture Admin',
            'email' => 'fixture-admin@example.com',
            'password' => Hash::make('password123'),
            'is_owner' => true,
            'is_approved' => true,
            'approved_at' => now(),
        ]);

        $event = Event::create([
            'judul' => 'Fixture Event',
            'genre' => 'Music',
            'durasi' => 110,
            'rating' => 'SU',
            'deskripsi' => 'Fixture event untuk authenticated smoke test',
            'is_active' => true,
            'admin_id' => $admin->id,
        ]);

        $venue = Venue::factory()->create([
            'nama' => 'Fixture Venue',
            'kota' => 'Jakarta',
            'is_active' => true,
        ]);

        $studio = Studio::factory()->create([
            'venue_id' => $venue->id,
            'nama' => 'Fixture Studio',
        ]);

        $jadwal = Jadwal::create([
            'event_id' => $event->id,
            'studio_id' => $studio->id,
            'tanggal' => Carbon::tomorrow()->toDateString(),
            'jam_mulai' => '20:00:00',
            'harga_tiket' => 125000,
            'max_tiket_regular' => 80,
        ]);

        $booking = Pemesanan::create([
            'user_id' => $user->id,
            'jadwal_id' => $jadwal->id,
            'nama_pemesan' => 'Fixture User',
            'no_hp' => '081111111111',
            'total_tiket' => 1,
            'total_harga' => 125000,
            'status' => 'pending',
        ]);

        DetailPemesanan::create([
            'pemesanan_id' => $booking->id,
            'jadwal_id' => $jadwal->id,
            'kelas' => 'Regular',
            'harga' => 125000,
        ]);

        return compact('user', 'admin', 'event', 'jadwal', 'booking');
    }
}
