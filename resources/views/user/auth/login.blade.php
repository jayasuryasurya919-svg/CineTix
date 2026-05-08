<x-auth-shell
    page-title="Login User - Eventix"
    badge="Eventix User Access"
    hero-title="Tiket event kamu, siap dalam hitungan detik."
    hero-copy="Login untuk pemesanan lebih cepat, pantau status pembayaran QRIS, dan buka e-ticket langsung saat check-in."
    panel-title="Welcome Back"
    panel-subtitle="Masuk ke akun user Eventix."
    :chips="['QR E-Ticket', 'Real-Time Seat Group', 'Showtimes Multi Venue']"
>
    <x-slot:messages>
        @if ($errors->any())
            <div class="alert error-box mb-3">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="alert mb-3" style="border: 1px solid rgba(16, 185, 129, 0.5); background: rgba(16, 185, 129, 0.15); color: #34d399; border-radius: 12px; padding: 12px 16px;">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            </div>
        @endif
    </x-slot:messages>

    <x-slot:form>
        <form method="post" action="{{ route('user.login.submit') }}" data-loading-text="Logging in...">
            @csrf
            <div class="input-group">
                <i class="bi bi-envelope input-icon"></i>
                <input class="form-control input with-icon" type="email" name="email" value="{{ old('email') }}" placeholder="Email address" required autofocus autocomplete="email">
            </div>
            <div class="input-group password-wrapper">
                <i class="bi bi-lock input-icon"></i>
                <input class="form-control input with-icon" type="password" name="password" id="password" placeholder="Password" required autocomplete="current-password">
                <button type="button" class="password-toggle" data-toggle-password data-target="password" title="Toggle password visibility">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember-user">
                    <label class="form-check-label" for="remember-user">Remember me</label>
                </div>
                <a href="{{ route('user.register') }}" style="font-size: 0.9rem;">Belum punya akun?</a>
            </div>
            <button class="btn-login" type="submit" data-submit-btn>
                <span>Log In</span>
                <i class="bi bi-arrow-right"></i>
            </button>
        </form>

        <div class="oauth-divider"><span>atau</span></div>
        <a class="btn-google" href="{{ route('user.google.redirect') }}">
            <span class="google-mark">G</span>
            <span>Login dengan Google</span>
        </a>
    </x-slot:form>

    <x-slot:footer>
        <div class="switch-row">
            <span>Belum punya akun? <a href="{{ route('user.register') }}">Daftar sekarang</a></span>
            <a href="{{ route('admin.login') }}"><i class="bi bi-shield-lock me-1"></i>Admin</a>
        </div>
    </x-slot:footer>

    <x-slot:scripts>
        <style>
            .oauth-divider {
                display: flex;
                align-items: center;
                gap: 10px;
                margin: 14px 0 10px;
                color: var(--muted);
                font-size: 0.82rem;
                text-transform: uppercase;
                letter-spacing: .06em;
            }
            .oauth-divider::before,
            .oauth-divider::after {
                content: "";
                height: 1px;
                flex: 1;
                background: rgba(255, 255, 255, 0.2);
            }
            .btn-google {
                width: 100%;
                border-radius: 12px;
                padding: 12px 14px;
                display: inline-flex;
                justify-content: center;
                align-items: center;
                gap: 10px;
                border: 1px solid rgba(255, 255, 255, 0.24);
                background: rgba(255, 255, 255, 0.08);
                color: #ffffff;
                font-weight: 700;
                transition: all .2s ease;
            }
            .btn-google:hover {
                background: rgba(255, 255, 255, 0.14);
                color: #ffffff;
                border-color: rgba(255, 255, 255, 0.38);
            }
            .btn-google .google-mark {
                width: 20px;
                height: 20px;
                border-radius: 50%;
                background: #fff;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 0.85rem;
                color: #ea4335;
                font-weight: 700;
            }
        </style>
    </x-slot:scripts>
</x-auth-shell>
