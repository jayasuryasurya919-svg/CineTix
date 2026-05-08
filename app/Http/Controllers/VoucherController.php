<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use App\Services\AuditLogService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class VoucherController extends Controller
{
    /**
     * Display admin vouchers list with filters.
     */
    public function index(Request $request): View
    {
        $vouchers = $this->getFilteredVouchers($request);
        $stats = $this->calculateVoucherStats();

        return view('admin.voucher.index', compact('vouchers', 'stats'));
    }

    /**
     * Get filtered vouchers based on request parameters.
     */
    private function getFilteredVouchers(Request $request)
    {
        $query = Voucher::query();

        if ($request->filled('q')) {
            $query->where('code', 'like', "%{$request->q}%");
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        return $query->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();
    }

    /**
     * Calculate voucher statistics.
     */
    private function calculateVoucherStats(): array
    {
        return [
            'total' => Voucher::count(),
            'active' => Voucher::where('is_active', true)->count(),
            'expired' => Voucher::where('valid_until', '<', Carbon::now())->count(),
            'fully_redeemed' => Voucher::whereColumn('used_count', '>=', 'usage_limit')->count(),
        ];
    }

    /**
     * Show form to create new voucher.
     */
    public function create(): View
    {
        return view('admin.voucher.create');
    }

    /**
     * Store new voucher.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateVoucherData($request);
        $voucher = Voucher::create($validated);

        $this->logVoucherCreation($voucher, $validated);

        return redirect()
            ->route('admin.vouchers.index')
            ->with('success', 'Voucher berhasil dibuat.');
    }

    /**
     * Show form to edit voucher.
     */
    public function edit(Voucher $voucher): View
    {
        return view('admin.voucher.edit', compact('voucher'));
    }

    /**
     * Update existing voucher.
     */
    public function update(Request $request, Voucher $voucher): RedirectResponse
    {
        $validated = $this->validateVoucherData($request, $voucher->id);
        $oldValues = $voucher->toArray();

        $voucher->update($validated);

        $this->logVoucherUpdate($voucher, $oldValues);

        return redirect()
            ->route('admin.vouchers.index')
            ->with('success', 'Voucher berhasil diperbarui.');
    }

    /**
     * Delete voucher.
     */
    public function destroy(Voucher $voucher): RedirectResponse
    {
        $oldValues = $voucher->toArray();

        $this->logVoucherDeletion($voucher, $oldValues);
        $voucher->delete();

        return redirect()
            ->route('admin.vouchers.index')
            ->with('success', 'Voucher berhasil dihapus.');
    }

    /**
     * Toggle voucher active status.
     */
    public function toggleStatus(Voucher $voucher): RedirectResponse
    {
        $oldValues = $voucher->toArray();
        $voucher->update(['is_active' => !$voucher->is_active]);

        $this->logVoucherStatusToggle($voucher, $oldValues);

        $status = $voucher->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()
            ->route('admin.vouchers.index')
            ->with('success', "Voucher berhasil {$status}.");
    }

    /**
     * Validate voucher data from request.
     */
    private function validateVoucherData(Request $request, ?int $excludeId = null): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:50', 'unique:vouchers,code' . ($excludeId ? ",{$excludeId}" : '')],
            'type' => ['required', 'in:percentage,fixed'],
            'value' => ['required', 'numeric', 'min:0'],
            'min_purchase' => ['nullable', 'numeric', 'min:0'],
            'max_discount' => ['nullable', 'numeric', 'min:0'],
            'usage_limit' => ['required', 'integer', 'min:1'],
            'valid_from' => ['required', 'date'],
            'valid_until' => ['required', 'date', 'after:valid_from'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ];

        $validated = $request->validate($rules);
        $validated['is_active'] = (bool) ($validated['is_active'] ?? false);
        $validated['code'] = strtoupper($validated['code']);

        if (!$excludeId) {
            $validated['used_count'] = 0;
        }

        return $validated;
    }

    /**
     * Log voucher creation.
     */
    private function logVoucherCreation(Voucher $voucher, array $data): void
    {
        AuditLogService::logCreate(
            Auth::guard('admin')->user(),
            $voucher,
            $data,
            'Created voucher: ' . $voucher->code
        );
    }

    /**
     * Log voucher update.
     */
    private function logVoucherUpdate(Voucher $voucher, array $oldValues): void
    {
        AuditLogService::logUpdate(
            Auth::guard('admin')->user(),
            $voucher,
            $oldValues,
            $voucher->fresh()->toArray(),
            'Updated voucher: ' . $voucher->code
        );
    }

    /**
     * Log voucher deletion.
     */
    private function logVoucherDeletion(Voucher $voucher, array $oldValues): void
    {
        AuditLogService::logDelete(
            Auth::guard('admin')->user(),
            $voucher,
            $oldValues,
            'Deleted voucher: ' . $voucher->code
        );
    }

    /**
     * Log voucher status toggle.
     */
    private function logVoucherStatusToggle(Voucher $voucher, array $oldValues): void
    {
        AuditLogService::logUpdate(
            Auth::guard('admin')->user(),
            $voucher,
            $oldValues,
            $voucher->fresh()->toArray(),
            'Toggled voucher status: ' . $voucher->code . ' to ' . ($voucher->is_active ? 'active' : 'inactive')
        );
    }

    /**
     * Validate voucher via API.
     */
    public function validateVoucher(Request $request): JsonResponse
    {
        $request->validate([
            'code' => ['required', 'string'],
            'total' => ['required', 'numeric', 'min:0'],
        ]);

        $voucher = Voucher::where('code', strtoupper($request->code))->first();

        if (!$voucher) {
            return response()->json([
                'valid' => false,
                'message' => 'Voucher tidak ditemukan.'
            ], 404);
        }

        if (!$voucher->isValid()) {
            return response()->json([
                'valid' => false,
                'message' => 'Voucher tidak valid atau sudah kadaluarsa.'
            ], 400);
        }

        $discount = $voucher->calculateDiscount($request->total);

        return response()->json([
            'valid' => true,
            'voucher' => [
                'code' => $voucher->code,
                'type' => $voucher->type,
                'value' => $voucher->value,
                'discount' => $discount,
            ],
            'new_total' => $request->total - $discount
        ]);
    }

    // ==================== USER METHODS ====================

    /**
     * Display available vouchers for users.
     */
    public function userIndex(): View
    {
        $vouchers = Voucher::where('is_active', true)
            ->where('valid_until', '>=', Carbon::now())
            ->whereColumn('used_count', '<', 'usage_limit')
            ->whereNotExists(function ($query) {
                $query->selectRaw('1')
                    ->from('user_vouchers')
                    ->whereColumn('user_vouchers.voucher_id', 'vouchers.id')
                    ->where('user_vouchers.user_id', Auth::id());
            })
            ->orderByDesc('created_at')
            ->paginate(12);

        return view('user.voucher.index', compact('vouchers'));
    }

    /**
     * Claim voucher by code.
     */
    public function claim(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'string', 'max:50'],
        ]);

        $voucher = Voucher::where('code', strtoupper($request->code))->first();

        if (!$voucher) {
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Voucher tidak ditemukan.',
                ], 404);
            }
            return back()->with('error', 'Voucher tidak ditemukan.');
        }

        if (!$voucher->isValid()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Voucher tidak valid atau sudah kadaluarsa.',
                ], 422);
            }
            return back()->with('error', 'Voucher tidak valid atau sudah kadaluarsa.');
        }

        if ($this->hasUserClaimedVoucher($voucher)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Anda sudah mengklaim voucher ini.',
                ], 409);
            }
            return back()->with('error', 'Anda sudah mengklaim voucher ini.');
        }

        $this->claimVoucherForUser($voucher);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Voucher berhasil diklaim!',
                'code' => strtoupper($voucher->code),
            ]);
        }

        return back()->with('success', 'Voucher berhasil diklaim!');
    }

    /**
     * Check if user has already claimed voucher.
     */
    private function hasUserClaimedVoucher(Voucher $voucher): bool
    {
        return DB::table('user_vouchers')
            ->where('user_id', Auth::id())
            ->where('voucher_id', $voucher->id)
            ->exists();
    }

    /**
     * Claim voucher for current user.
     */
    private function claimVoucherForUser(Voucher $voucher): void
    {
        DB::table('user_vouchers')->insert([
            'user_id' => Auth::id(),
            'voucher_id' => $voucher->id,
            'claimed_at' => Carbon::now(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
    }
}

