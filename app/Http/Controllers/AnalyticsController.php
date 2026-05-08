<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\Event;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;

class AnalyticsController extends Controller
{
    /**
     * Lightweight analytics stats for realtime widgets.
     */
    public function apiStats(): JsonResponse
    {
        $today = Carbon::today();

        return response()->json([
            'today_revenue' => Pemesanan::where('status', 'paid')
                ->whereDate('created_at', $today)
                ->sum('total_harga'),
            'today_bookings' => Pemesanan::whereDate('created_at', $today)->count(),
            'total_events' => Event::where('is_active', true)->count(),
            'total_users' => User::count(),
            'pending_bookings' => Pemesanan::where('status', 'pending')->count(),
        ]);
    }
}
