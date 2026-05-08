<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    /**
     * Show admin login form.
     */
    public function showLoginForm(): View|RedirectResponse
    {
        if (auth('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }
        if (auth('web')->check()) {
            return redirect()->route('user.dashboard');
        }

        return view('admin.auth.login');
    }

    /**
     * Show admin access request form.
     */
    public function showRegisterForm(): View|RedirectResponse
    {
        if (auth('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }
        if (auth('web')->check()) {
            return redirect()->route('user.dashboard');
        }

        return view('admin.auth.register');
    }

    /**
     * Handle admin access request submission.
     */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:admins,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        Admin::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'is_owner' => false,
            'is_approved' => false,
            'approved_at' => null,
            'approved_by' => null,
            'rejected_at' => null,
            'approval_note' => null,
        ]);

        return redirect()
            ->route('admin.login')
            ->with('success', 'Pengajuan akun admin berhasil dikirim. Tunggu persetujuan pemilik aplikasi.');
    }

    /**
     * Handle admin login.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $this->validateLoginData($request);
        $admin = Admin::query()->where('email', $credentials['email'])->first();

        if ($admin && !$admin->is_approved) {
            $message = $admin->rejected_at
                ? 'Akun admin Anda ditolak. Hubungi pemilik aplikasi untuk detail.'
                : 'Akun admin Anda masih menunggu persetujuan pemilik aplikasi.';

            return back()->withErrors([
                'email' => $message,
            ])->onlyInput('email');
        }

        if (Auth::guard('admin')->attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
            'is_approved' => true,
        ], $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    /**
     * Handle admin logout.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    /**
     * Validate login data from request.
     */
    private function validateLoginData(Request $request): array
    {
        return $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);
    }
}
