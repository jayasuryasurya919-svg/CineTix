<x-auth-shell
    page-title="Register User - Eventix"
    badge="Eventix User Access"
    hero-title="Buat akun dan mulai memesan event favoritmu."
    hero-copy="Daftar akun untuk akses pemesanan tiket, riwayat pesanan, dan e-ticket dalam satu dashboard."
    panel-title="Create Account"
    panel-subtitle="Buat akun user Eventix."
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
    </x-slot:messages>

    <x-slot:form>
        <form method="post" action="{{ route('user.register.submit') }}" data-loading-text="Creating account...">
            @csrf
            <div class="input-group">
                <i class="bi bi-person input-icon"></i>
                <input class="form-control input with-icon" name="name" value="{{ old('name') }}" placeholder="Nama Lengkap" required autofocus autocomplete="name">
            </div>
            <div class="input-group">
                <i class="bi bi-envelope input-icon"></i>
                <input class="form-control input with-icon" type="email" name="email" value="{{ old('email') }}" placeholder="Email address" required autocomplete="email">
            </div>
            <div class="input-group password-wrapper">
                <i class="bi bi-lock input-icon"></i>
                <input class="form-control input with-icon" type="password" name="password" id="password" placeholder="Password" required autocomplete="new-password">
                <button type="button" class="password-toggle" data-toggle-password data-target="password" title="Toggle password visibility">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
            <div class="password-strength">
                <div class="password-strength-bar" id="strengthBar"></div>
            </div>
            <div class="input-group password-wrapper mt-3">
                <i class="bi bi-shield-check input-icon"></i>
                <input class="form-control input with-icon" type="password" name="password_confirmation" id="passwordConfirm" placeholder="Konfirmasi Password" required autocomplete="new-password">
            </div>
            <div class="form-check mb-3 mt-3">
                <input class="form-check-input" type="checkbox" name="terms" value="1" id="terms" required>
                <label class="form-check-label" for="terms">Saya setuju dengan <a href="{{ route('public.policies') }}#terms">Syarat & Ketentuan</a></label>
            </div>
            <button class="btn-login" type="submit" data-submit-btn>
                <span>Create Account</span>
                <i class="bi bi-arrow-right"></i>
            </button>
        </form>
    </x-slot:form>

    <x-slot:footer>
        <div class="switch-row">
            <span>Sudah punya akun? <a href="{{ route('user.login') }}">Masuk</a></span>
            <a href="{{ route('admin.login') }}"><i class="bi bi-shield-lock me-1"></i>Admin</a>
        </div>
    </x-slot:footer>

    <x-slot:scripts>
        <style>
            .password-strength {
                height: 4px;
                background: rgba(255,255,255,0.1);
                border-radius: 2px;
                margin-top: 8px;
                overflow: hidden;
            }
            .password-strength-bar {
                height: 100%;
                width: 0;
                transition: all 0.3s ease;
                border-radius: 2px;
            }
            .password-strength-bar.weak { width: 33%; background: #ef4444; }
            .password-strength-bar.medium { width: 66%; background: #f59e0b; }
            .password-strength-bar.strong { width: 100%; background: #10b981; }
        </style>
        <script>
            const passwordInput = document.getElementById('password');
            const strengthBar = document.getElementById('strengthBar');
            if (passwordInput && strengthBar) {
                passwordInput.addEventListener('input', function () {
                    const value = this.value;
                    let strength = 0;
                    if (value.length >= 8) strength++;
                    if (value.match(/[a-z]/) && value.match(/[A-Z]/)) strength++;
                    if (value.match(/[0-9]/)) strength++;
                    if (value.match(/[^a-zA-Z0-9]/)) strength++;
                    strengthBar.className = 'password-strength-bar';
                    if (value.length > 0) {
                        if (strength <= 1) strengthBar.classList.add('weak');
                        else if (strength === 2) strengthBar.classList.add('medium');
                        else strengthBar.classList.add('strong');
                    }
                });
            }
        </script>
    </x-slot:scripts>
</x-auth-shell>
