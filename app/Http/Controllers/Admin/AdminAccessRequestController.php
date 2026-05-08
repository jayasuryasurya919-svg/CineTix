<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminAccessRequestController extends Controller
{
    public function index(): View
    {
        $pendingAdmins = Admin::query()
            ->where('is_owner', false)
            ->where('is_approved', false)
            ->whereNull('rejected_at')
            ->latest()
            ->get();

        $recentDecisionAdmins = Admin::query()
            ->where('is_owner', false)
            ->where(function ($query) {
                $query->where('is_approved', true)->orWhereNotNull('rejected_at');
            })
            ->latest()
            ->take(20)
            ->get();

        return view('admin.access-requests.index', compact(
            'pendingAdmins',
            'recentDecisionAdmins'
        ));
    }

    public function approve(Admin $admin, Request $request): RedirectResponse
    {
        if ($admin->is_owner) {
            return back()->withErrors(['email' => 'Akun owner tidak dapat diubah lewat menu ini.']);
        }

        $admin->update([
            'is_approved' => true,
            'approved_at' => now(),
            'approved_by' => Auth::guard('admin')->id(),
            'rejected_at' => null,
            'approval_note' => trim((string) $request->input('approval_note')) ?: null,
        ]);

        return back()->with('success', 'Pengajuan owner event berhasil disetujui.');
    }

    public function reject(Admin $admin, Request $request): RedirectResponse
    {
        if ($admin->is_owner) {
            return back()->withErrors(['email' => 'Akun owner tidak dapat diubah lewat menu ini.']);
        }

        $validated = $request->validate([
            'approval_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $admin->update([
            'is_approved' => false,
            'approved_at' => null,
            'approved_by' => Auth::guard('admin')->id(),
            'rejected_at' => now(),
            'approval_note' => $validated['approval_note'] ?? 'Pengajuan ditolak oleh pemilik aplikasi.',
        ]);

        return back()->with('success', 'Pengajuan owner event berhasil ditolak.');
    }
}
