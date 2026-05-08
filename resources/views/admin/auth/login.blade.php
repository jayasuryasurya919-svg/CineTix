<x-auth-shell
    page-title="Login Admin - Eventix"
    badge="Eventix Admin Access"
    hero-title="Control panel untuk kelola seluruh event."
    hero-copy="Masuk sebagai admin untuk mengatur jadwal, harga kelas tiket, verifikasi pembayaran, dan monitoring sold out."
    panel-title="Welcome Back"
    panel-subtitle="Masuk ke akun admin Eventix."
    :chips="['Event Management', 'Monitoring Pemesanan', 'Ticket Validation']"
    variant="admin"
>
    <x-slot:messages>
        @if (session('success'))
            <div class="alert alert-success mb-3">
                {{ session('success') }}
            </div>
        @endif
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
        <form method="post" action="{{ route('admin.login.submit') }}" data-loading-text="Logging in...">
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
                    <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember-admin">
                    <label class="form-check-label" for="remember-admin">Remember me</label>
                </div>
                <a href="{{ route('admin.register') }}" style="font-size: 0.9rem;">Butuh akses admin?</a>
            </div>
            <button class="btn-login" type="submit" data-submit-btn>
                <span>Log In</span>
                <i class="bi bi-arrow-right"></i>
            </button>
        </form>
    </x-slot:form>

    <x-slot:footer>
        <div class="switch-row">
            <span><i class="bi bi-shield-lock me-1"></i>Panel khusus admin</span>
            <a href="{{ route('admin.register') }}"><i class="bi bi-person-plus me-1"></i>Ajukan akses admin</a>
        </div>
        <div class="switch-row mt-2">
            <span></span>
            <a href="{{ route('user.login') }}"><i class="bi bi-person me-1"></i>Login User</a>
        </div>
    </x-slot:footer>
</x-auth-shell>
