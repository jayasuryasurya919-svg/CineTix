<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Laravel\Socialite\Facades\Socialite;

class UserAuthController extends Controller
{
    /**
     * Show user login form.
     */
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::guard('web')->check()) {
            return redirect()->route('user.dashboard');
        }

        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('user.auth.login');
    }

    /**
     * Show user registration form.
     */
    public function showRegisterForm(): View|RedirectResponse
    {
        if (Auth::guard('web')->check()) {
            return redirect()->route('user.dashboard');
        }

        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('user.auth.register');
    }

    /**
     * Handle user registration.
     */
    public function register(Request $request): RedirectResponse
    {
        $validated = $this->validateRegistrationData($request);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        Auth::guard('web')->login($user);

        return redirect()->intended(route('user.dashboard'));
    }

    /**
     * Handle user login.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $this->validateLoginData($request);

        if (Auth::guard('web')->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('user.dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    /**
     * Redirect user to Google OAuth.
     */
    public function redirectToGoogle(Request $request): RedirectResponse
    {
        if ($request->filled('redirect')) {
            $redirect = (string) $request->query('redirect');
            if (Str::startsWith($redirect, ['/user', '/showtimes', '/'])) {
                $request->session()->put('url.intended', $redirect);
            }
        }

        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle Google OAuth callback.
     */
    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            $email = strtolower(trim((string) $googleUser->getEmail()));
            if ($email === '') {
                return redirect()
                    ->route('user.login')
                    ->withErrors(['email' => 'Akun Google tidak memiliki email yang valid.']);
            }

            $user = User::where('email', $email)->first();

            if (!$user) {
                $user = User::create([
                    'name' => $googleUser->getName() ?: $googleUser->getNickname() ?: 'User Google',
                    'email' => $email,
                    'password' => Hash::make(Str::random(40)),
                ]);
            } elseif (empty($user->name) && ($googleUser->getName() || $googleUser->getNickname())) {
                $user->name = $googleUser->getName() ?: $googleUser->getNickname();
                $user->save();
            }

            Auth::guard('web')->login($user, true);
            $request->session()->regenerate();

            return redirect()->intended(route('user.dashboard'));
        } catch (\Throwable $e) {
            return redirect()
                ->route('user.login')
                ->withErrors(['email' => 'Login Google gagal. Silakan coba lagi.']);
        }
    }

    /**
     * Handle user logout.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('user.login');
    }

    /**
     * Validate registration data from request.
     */
    private function validateRegistrationData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);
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
