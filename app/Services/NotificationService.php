<?php

namespace App\Services;

use App\Mail\BookingConfirmationMail;
use App\Models\Admin;
use App\Models\Pemesanan;
use App\Models\Review;
use App\Models\User;
use App\Notifications\SystemNotification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    /**
     * Notify user and admins when booking is created.
     */
    public function notifyBookingCreated(Pemesanan $pemesanan): void
    {
        $eventTitle = $pemesanan->jadwal?->event?->judul ?? 'Event';
        $sessionInfo = optional($pemesanan->jadwal?->tanggal)->format('d/m/Y') . ' ' . ($pemesanan->jadwal?->jam_mulai ?? '-');

        $user = User::find($pemesanan->user_id);
        if ($user) {
            $user->notify(new SystemNotification(
                'Pemesanan Berhasil',
                'Pesanan untuk ' . $eventTitle . ' pada sesi ' . $sessionInfo . ' berhasil dibuat.',
                route('user.bookings.show', $pemesanan),
                'success'
            ));
        }

        Admin::query()->get()->each(function (Admin $admin) use ($pemesanan, $eventTitle, $sessionInfo) {
            $admin->notify(new SystemNotification(
                'Pesanan Baru User',
                'Ada pesanan baru #' . $pemesanan->id . ' untuk ' . $eventTitle . ' (' . $sessionInfo . ').',
                route('admin.pemesanans.show', $pemesanan),
                'info'
            ));
        });
    }

    /**
     * Notify user and admins when payment is confirmed.
     */
    public function notifyPaymentConfirmed(Pemesanan $pemesanan): void
    {
        $eventTitle = $pemesanan->jadwal?->event?->judul ?? 'Event';
        $sessionInfo = optional($pemesanan->jadwal?->tanggal)->format('d/m/Y') . ' ' . ($pemesanan->jadwal?->jam_mulai ?? '-');
        $paymentMethod = $pemesanan->payment_method_label;

        $user = User::find($pemesanan->user_id);
        if ($user) {
            $user->notify(new SystemNotification(
                'Pembayaran Berhasil',
                'Pembayaran ' . $paymentMethod . ' untuk ' . $eventTitle . ' pada sesi ' . $sessionInfo . ' telah dikonfirmasi.',
                route('user.bookings.show', $pemesanan),
                'success'
            ));

            if (!empty($user->email)) {
                $this->sendBookingConfirmationEmail($user->email, $pemesanan);
            }
        }

        Admin::chunk(100, function ($admins) use ($pemesanan, $eventTitle, $sessionInfo) {
            foreach ($admins as $admin) {
                $admin->notify(new SystemNotification(
                    'Pembayaran Diterima',
                    'Pembayaran ' . $pemesanan->payment_method_label . ' untuk pesanan #' . $pemesanan->id . ' ' . $eventTitle . ' (' . $sessionInfo . ') telah dikonfirmasi.',
                    route('admin.pemesanans.show', $pemesanan),
                    'info'
                ));
            }
        });
    }

    /**
     * Queue booking confirmation email.
     */
    public function sendBookingConfirmationEmail(string $email, Pemesanan $pemesanan): void
    {
        try {
            Mail::to($email)->queue(new BookingConfirmationMail($pemesanan));
        } catch (\Throwable $e) {
            Log::warning('Failed to queue booking confirmation email', [
                'booking_id' => $pemesanan->id,
                'email' => $email,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Notify admins when user submits payment proof (needs verification).
     */
    public function notifyPaymentSubmitted(Pemesanan $pemesanan): void
    {
        $eventTitle = $pemesanan->jadwal?->event?->judul ?? 'Event';
        $sessionInfo = optional($pemesanan->jadwal?->tanggal)->format('d/m/Y') . ' ' . ($pemesanan->jadwal?->jam_mulai ?? '-');
        $paymentMethod = $pemesanan->payment_method_label;

        $user = User::find($pemesanan->user_id);
        if ($user) {
            $user->notify(new SystemNotification(
                'Bukti Pembayaran Terkirim',
                'Bukti pembayaran ' . $paymentMethod . ' untuk ' . $eventTitle . ' (' . $sessionInfo . ') sudah terkirim dan menunggu verifikasi admin.',
                route('user.bookings.show', $pemesanan),
                'info'
            ));
        }

        Admin::chunk(100, function ($admins) use ($pemesanan, $eventTitle, $sessionInfo) {
            foreach ($admins as $admin) {
                $admin->notify(new SystemNotification(
                    'Verifikasi Pembayaran',
                    'Ada bukti pembayaran ' . $pemesanan->payment_method_label . ' untuk pesanan #' . $pemesanan->id . ' ' . $eventTitle . ' (' . $sessionInfo . ').',
                    route('admin.pemesanans.show', $pemesanan),
                    'warning'
                ));
            }
        });
    }

    /**
     * Notify user when payment is rejected.
     */
    public function notifyPaymentRejected(Pemesanan $pemesanan): void
    {
        $eventTitle = $pemesanan->jadwal?->event?->judul ?? 'Event';
        $sessionInfo = optional($pemesanan->jadwal?->tanggal)->format('d/m/Y') . ' ' . ($pemesanan->jadwal?->jam_mulai ?? '-');
        $paymentMethod = $pemesanan->payment_method_label;

        $user = User::find($pemesanan->user_id);
        if ($user) {
            $note = trim((string) ($pemesanan->verification_note ?? ''));
            $suffix = $note !== '' ? ' Catatan: ' . $note : '';

            $user->notify(new SystemNotification(
                'Pembayaran Ditolak',
                'Pembayaran ' . $paymentMethod . ' untuk ' . $eventTitle . ' (' . $sessionInfo . ') ditolak.' . $suffix,
                route('user.bookings.show', $pemesanan),
                'danger'
            ));
        }
    }

    /**
     * Notify user when review is approved.
     */
    public function notifyReviewApproved(Review $review): void
    {
        $eventTitle = $review->event?->judul ?? 'Event';
        $viewUrl = $review->booking ? route('user.bookings.show', $review->booking) : route('public.showtimes');

        $review->user?->notify(new SystemNotification(
            'Review Disetujui',
            'Review Anda untuk ' . $eventTitle . ' telah disetujui dan akan tampil di halaman event.',
            $viewUrl,
            'success'
        ));
    }

    /**
     * Notify user when review is rejected.
     */
    public function notifyReviewRejected(Review $review, ?string $reason = null): void
    {
        $eventTitle = $review->event?->judul ?? 'Event';
        $viewUrl = $review->booking ? route('user.bookings.show', $review->booking) : route('public.showtimes');
        $reasonText = trim((string) $reason);
        $suffix = $reasonText !== '' ? ' Alasan: ' . $reasonText : '';

        $review->user?->notify(new SystemNotification(
            'Review Ditolak',
            'Review Anda untuk ' . $eventTitle . ' tidak disetujui.' . $suffix,
            $viewUrl,
            'danger'
        ));
    }

    /**
     * Notify user when review is deleted by admin.
     */
    public function notifyReviewDeleted(Review $review): void
    {
        $eventTitle = $review->event?->judul ?? 'Event';
        $viewUrl = $review->booking ? route('user.bookings.show', $review->booking) : route('public.showtimes');

        $review->user?->notify(new SystemNotification(
            'Review Dihapus',
            'Review Anda untuk ' . $eventTitle . ' telah dihapus oleh admin karena tidak memenuhi kebijakan konten.',
            $viewUrl,
            'warning'
        ));
    }
}
