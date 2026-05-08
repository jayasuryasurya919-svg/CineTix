<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Jadwal;
use App\Models\Pemesanan;
use App\Models\Studio;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Display reports dashboard.
     */
    public function index(): View
    {
        $stats = [
            'events' => Event::count(),
            'studios' => Studio::count(),
            'sessions' => Jadwal::count(),
            'bookings' => Pemesanan::count(),
        ];

        return view('admin.reports.index', compact('stats'));
    }
}
