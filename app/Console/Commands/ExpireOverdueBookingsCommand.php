<?php

namespace App\Console\Commands;

use App\Models\Pemesanan;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ExpireOverdueBookingsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'booking:expire-overdue 
                            {--hours=24 : Number of hours after which a booking expires}
                            {--dry-run : Run without making changes}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Expire pending bookings that have exceeded the allowed time';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $hours = (int) $this->option('hours');
        $dryRun = $this->option('dry-run');
        
        $this->info("Starting booking expiration check (timeout: {$hours} hours)...");
        
        if ($dryRun) {
            $this->warn('Running in DRY-RUN mode - no changes will be made');
        }
        $today = now()->toDateString();
        $nowTime = now()->format('H:i:s');

        // Expire pending bookings whose session time has passed.
        // This aligns with "payment missed" behavior shown to users.
        $query = Pemesanan::where('status', 'pending')
            ->whereHas('jadwal', function ($q) use ($today, $nowTime) {
                $q->whereDate('tanggal', '<', $today)
                    ->orWhere(function ($sub) use ($today, $nowTime) {
                        $sub->whereDate('tanggal', $today)
                            ->whereTime('jam_mulai', '<', $nowTime);
                    });
            });

        $pendingBookings = $query->get();
        
        if ($pendingBookings->isEmpty()) {
            $this->info('No pending bookings to expire.');
            return Command::SUCCESS;
        }

        $this->info("Found {$pendingBookings->count()} pending bookings to expire.");

        $expired = 0;
        
        foreach ($pendingBookings as $booking) {
            try {
                if (!$dryRun) {
                    $booking->update(['status' => 'expired']);

                    Log::info('Booking expired', [
                        'id' => $booking->id,
                        'user_id' => $booking->user_id,
                        'jadwal_id' => $booking->jadwal_id,
                        'total_harga' => $booking->total_harga,
                        'created_at' => $booking->created_at,
                    ]);
                }
                
                $expired++;
                
                $this->line("Expired booking #{$booking->id} - {$booking->nama_pemesan}");
                
            } catch (\Throwable $e) {
                $this->error("Failed to expire booking #{$booking->id}: {$e->getMessage()}");
                Log::error('Failed to expire booking', [
                    'booking_id' => $booking->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        $message = $dryRun 
            ? "DRY-RUN: Would have expired {$expired} bookings"
            : "Successfully expired {$expired} bookings";

        $this->info($message);

        Log::info('Booking expiration completed', [
            'total_found' => $pendingBookings->count(),
            'expired' => $expired,
            'dry_run' => $dryRun,
        ]);

        return Command::SUCCESS;
    }
}
