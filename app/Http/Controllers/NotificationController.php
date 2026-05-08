<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Event;
use App\Models\Pemesanan;
use App\Models\User;
use App\Notifications\SystemNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class NotificationController extends Controller
{
    /**
     * Display admin notifications list.
     */
    public function adminIndex(): RedirectResponse
    {
        return redirect()
            ->route('admin.notifications.create')
            ->with('success', 'Inbox notifikasi internal sudah dinonaktifkan. Gunakan halaman ini untuk kirim notifikasi via email.');
    }

    /**
     * Display user notifications list.
     */
    public function userIndex(): RedirectResponse
    {
        return redirect()
            ->route('user.dashboard')
            ->with('success', 'Notifikasi sekarang dikirim langsung ke email akun Anda.');
    }

    /**
     * Show form to create and send notifications.
     */
    public function adminCreate(): View
    {
        $events = Event::where('is_active', true)
            ->orderBy('judul')
            ->get();

        $eventUsers = $this->getEventUsers();
        $eventStats = $this->getEventBookingStats();

        return view('admin.notification.create', [
            'events' => $events,
            'eventUsersMap' => $eventUsers,
            'eventBookingStatsMap' => $eventStats,
        ]);
    }

    /**
     * Get users grouped by event for notification targeting.
     */
    private function getEventUsers()
    {
        return DB::table('bookings')
            ->join('jadwals', 'bookings.jadwal_id', '=', 'jadwals.id')
            ->join('users', 'bookings.user_id', '=', 'users.id')
            ->select('jadwals.event_id', 'users.id', 'users.name', 'users.email')
            ->distinct()
            ->get()
            ->groupBy('event_id')
            ->map(fn ($rows) => $rows->map(fn ($user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ])->values());
    }

    /**
     * Get booking statistics grouped by event.
     */
    private function getEventBookingStats()
    {
        return DB::table('bookings')
            ->join('jadwals', 'bookings.jadwal_id', '=', 'jadwals.id')
            ->selectRaw('
                jadwals.event_id as event_id, 
                COUNT(*) as total_bookings, 
                SUM(CASE WHEN bookings.user_id IS NOT NULL THEN 1 ELSE 0 END) as account_bookings
            ')
            ->groupBy('jadwals.event_id')
            ->get()
            ->keyBy('event_id')
            ->map(fn ($row) => [
                'total' => (int) $row->total_bookings,
                'with_account' => (int) $row->account_bookings,
                'without_account' => (int) $row->total_bookings - (int) $row->account_bookings,
            ]);
    }

    /**
     * Send notifications to users.
     */
    public function adminSend(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', 'in:issue,cancel'],
            'audience' => ['required', 'in:all,all_accounts,all_users,all_admins,owners,admins,booked_event'],
            'recipient_mode' => ['nullable', 'in:all,single'],
            'event_id' => ['nullable', 'required_if:audience,booked_event', 'exists:events,id'],
            'user_id' => ['nullable', 'required_if:recipient_mode,single', 'exists:users,id'],
            'title' => ['nullable', 'string', 'max:120'],
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $validated['audience'] = $this->normalizeAudience($validated['audience']);
        $event = $this->getEventFromRequest($validated);
        $notificationData = $this->buildNotificationData($validated, $event);
        $recipients = $this->getTargetRecipients($validated);

        if ($recipients->isEmpty()) {
            return back()
                ->withInput()
                ->with('error', 'Tidak ada akun Eventix yang menjadi target email.');
        }

        $this->sendNotifications($recipients, $notificationData, $event);

        return redirect()
            ->route('admin.notifications.create')
            ->with('success', "Email notifikasi berhasil dikirim ke {$recipients->count()} akun Eventix.");
    }

    /**
     * Normalize legacy audience values.
     */
    private function normalizeAudience(string $audience): string
    {
        return $audience === 'all' ? 'all_users' : $audience;
    }

    /**
     * Get event from validated data.
     */
    private function getEventFromRequest(array $data): ?Event
    {
        return empty($data['event_id']) ? null : Event::find($data['event_id']);
    }

    /**
     * Build notification data array.
     */
    private function buildNotificationData(array $data, ?Event $event): array
    {
        $defaultTitle = $data['category'] === 'cancel'
            ? 'Pemberitahuan Pembatalan Acara'
            : 'Pemberitahuan Gangguan Sistem/Acara';

        return [
            'title' => trim($data['title'] ?? '') ?: $defaultTitle,
            'level' => $data['category'] === 'cancel' ? 'danger' : 'warning',
            'url' => route('public.showtimes'),
            'message' => $data['message'],
        ];
    }

    /**
     * Get target users based on audience selection.
     */
    private function getTargetRecipients(array $data)
    {
        if ($data['audience'] === 'all_accounts') {
            return User::query()
                ->get()
                ->concat(
                    Admin::query()
                        ->where('is_approved', true)
                        ->get()
                )
                ->values();
        }

        if ($data['audience'] === 'all_users') {
            return User::query()->get();
        }

        if ($data['audience'] === 'all_admins') {
            return Admin::query()
                ->where('is_approved', true)
                ->get();
        }

        if ($data['audience'] === 'owners') {
            return Admin::query()
                ->where('is_approved', true)
                ->where('is_owner', true)
                ->get();
        }

        if ($data['audience'] === 'admins') {
            return Admin::query()
                ->where('is_approved', true)
                ->where('is_owner', false)
                ->get();
        }

        $userIds = Pemesanan::query()
            ->whereNotNull('user_id')
            ->whereHas('jadwal', fn ($q) => $q->where('event_id', $data['event_id']))
            ->distinct()
            ->pluck('user_id');

        if (($data['recipient_mode'] ?? 'all') === 'single') {
            $selectedId = (int) ($data['user_id'] ?? 0);
            
            if (!$userIds->contains($selectedId)) {
                return collect();
            }
            
            return $query->whereKey($selectedId)->get();
        }

        return User::query()->whereIn('id', $userIds)->get();
    }

    /**
     * Send notifications to notifiable accounts.
     */
    private function sendNotifications($recipients, array $data, ?Event $event): void
    {
        foreach ($recipients as $recipient) {
            $message = $event ? "[{$event->judul}] {$data['message']}" : $data['message'];
            
            $recipient->notify(new SystemNotification(
                $data['title'],
                $message,
                $data['url'],
                $data['level']
            ));
        }
    }

    /**
     * Mark all user notifications as read.
     */
    public function userMarkAllRead(): RedirectResponse
    {
        return redirect()
            ->route('user.dashboard')
            ->with('success', 'Inbox internal sudah dinonaktifkan. Silakan cek email Anda untuk update terbaru.');
    }

    /**
     * Mark all admin notifications as read.
     */
    public function adminMarkAllRead(): RedirectResponse
    {
        return redirect()
            ->route('admin.notifications.create')
            ->with('success', 'Inbox internal admin sudah dinonaktifkan. Pengiriman notifikasi sekarang dilakukan lewat email.');
    }
}
