<x-auth-shell
    page-title="Pengajuan Admin - Eventix"
    badge="Admin Access Request"
    hero-title="Ajukan akses panel admin Eventix."
    hero-copy="Siapa pun bisa mendaftar calon owner event. Login akan aktif setelah disetujui Admin CineTix."
    panel-title="Ajukan Akses"
    panel-subtitle="Isi data berikut untuk meminta persetujuan Admin CineTix sebagai owner event."
    :chips="['Request Approval', 'Secure Access', 'Owner Verification']"
    variant="admin"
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
        <form method="post" action="{{ route('admin.register.submit') }}" data-loading-text="Mengirim pengajuan...">
            @csrf
            <div class="input-group">
                <i class="bi bi-person input-icon"></i>
                <input class="form-control input with-icon" type="text" name="name" value="{{ old('name') }}" placeholder="Nama lengkap" required autofocus>
            </div>
            <div class="input-group">
                <i class="bi bi-envelope input-icon"></i>
                <input class="form-control input with-icon" type="email" name="email" value="{{ old('email') }}" placeholder="Email aktif" required autocomplete="email">
            </div>
            <div class="input-group password-wrapper">
                <i class="bi bi-lock input-icon"></i>
                <input class="form-control input with-icon" type="password" name="password" id="password" placeholder="Password" required autocomplete="new-password">
                <button type="button" class="password-toggle" data-toggle-password data-target="password" title="Toggle password visibility">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
            <div class="input-group password-wrapper">
                <i class="bi bi-lock-fill input-icon"></i>
                <input class="form-control input with-icon" type="password" name="password_confirmation" id="password_confirmation" placeholder="Konfirmasi password" required autocomplete="new-password">
            </div>
            <button class="btn-login" type="submit" data-submit-btn>
                <span>Kirim Pengajuan</span>
                <i class="bi bi-send"></i>
            </button>
        </form>
    </x-slot:form>

    <x-slot:footer>
        <div class="switch-row">
            <span><i class="bi bi-person-badge me-1"></i>Perlu persetujuan Admin CineTix</span>
            <a href="{{ route('admin.login') }}"><i class="bi bi-box-arrow-in-right me-1"></i>Kembali ke Login</a>
        </div>
    </x-slot:footer>
</x-auth-shell>
