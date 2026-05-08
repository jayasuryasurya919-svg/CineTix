@extends('admin.layouts.app')

@section('content')
    <style>
        .admin-photo-preview {
            width: 64px;
            height: 64px;
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid rgba(148, 163, 184, 0.3);
            background: rgba(148, 163, 184, 0.08);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .admin-photo-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .admin-photo-fallback {
            width: 100%;
            height: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, #7c6bff, #4ea3ff);
            font-size: 1.1rem;
        }
        .admin-photo-preview.is-pending {
            outline: 2px solid rgba(37, 99, 235, 0.3);
            outline-offset: 3px;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 991.98px) {
            .card-surface.p-4 {
                padding: 1.25rem !important;
            }
        }
        @media (max-width: 767.98px) {
            .card-surface.p-4 {
                padding: 1rem !important;
            }
            .admin-photo-preview {
                width: 56px;
                height: 56px;
            }
            .admin-photo-fallback {
                font-size: 1rem;
            }
        }
        @media (max-width: 575.98px) {
            .card-surface.p-4 {
                padding: 0.875rem !important;
            }
            .admin-photo-preview {
                width: 48px;
                height: 48px;
            }
            .admin-photo-fallback {
                font-size: 0.9rem;
            }
            .d-flex.flex-wrap.align-items-center.gap-3 {
                gap: 0.75rem !important;
            }
        }
    </style>
    <div class="card-surface p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="h4 page-title mb-1">Pengaturan Akun</h1>
                <p class="text-muted mb-0">Kelola profil dan keamanan akun admin Anda.</p>
            </div>
            <span class="badge {{ $admin->is_owner ? 'bg-warning text-dark' : 'bg-info' }}">
                {{ $admin->is_owner ? 'Admin' : 'Owner Event' }}
            </span>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card-surface p-4 h-100">
                <h2 class="h5 mb-3">Informasi Akun</h2>
                <form method="post" action="{{ route('admin.account.profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')
                    <div class="mb-3">
                        <label class="form-label">Foto Profil</label>
                        <div class="d-flex flex-wrap align-items-center gap-3">
                            <div class="admin-photo-preview" id="adminPhotoPreview">
                                @if ($admin->profile_photo_url)
                                    <img id="adminPhotoPreviewImg" src="{{ $admin->profile_photo_url }}" alt="Foto profil {{ $admin->name }}">
                                @else
                                    <div class="admin-photo-fallback" id="adminPhotoFallback">
                                        {{ strtoupper(substr($admin->name, 0, 1)) }}
                                    </div>
                                @endif
                            </div>
                            <div class="flex-grow-1">
                                <input class="form-control" type="file" name="profile_photo" accept=".jpg,.jpeg,.png,.webp" id="adminPhotoInput">
                                <div class="form-text">Format JPG/PNG/WEBP, maks 2MB. Foto yang dipilih akan langsung tampil di preview ini.</div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input class="form-control" name="name" value="{{ old('name', $admin->name) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input class="form-control" type="email" name="email" value="{{ old('email', $admin->email) }}" required>
                    </div>
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-save me-1"></i>Simpan Informasi
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card-surface p-4 h-100">
                <h2 class="h5 mb-3">Ubah Password</h2>
                <form method="post" action="{{ route('admin.account.password.update') }}">
                    @csrf
                    @method('PATCH')
                    <div class="mb-3">
                        <label class="form-label">Password Saat Ini</label>
                        <input class="form-control" type="password" name="current_password" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password Baru</label>
                        <input class="form-control" type="password" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password Baru</label>
                        <input class="form-control" type="password" name="password_confirmation" required>
                    </div>
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-shield-lock me-1"></i>Perbarui Password
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-lg-6">
            <div class="card-surface p-4 h-100">
                <h2 class="h5 mb-3">Preferensi Tampilan</h2>
                <div class="mb-3">
                    <label class="form-label d-block">Tema</label>
                    <div class="d-flex flex-wrap gap-3">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="admin_theme" id="adminThemeLight" value="light">
                            <label class="form-check-label" for="adminThemeLight">
                                <i class="bi bi-sun me-1"></i>Light
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="admin_theme" id="adminThemeDark" value="dark">
                            <label class="form-check-label" for="adminThemeDark">
                                <i class="bi bi-moon-stars me-1"></i>Dark
                            </label>
                        </div>
                    </div>
                    <div class="form-text">Tema akan berlaku di seluruh panel admin.</div>
                </div>
                <div class="mb-3">
                    <label class="form-label d-block">Sidebar</label>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="adminSidebarCompact">
                        <label class="form-check-label" for="adminSidebarCompact">Aktifkan mode compact</label>
                    </div>
                    <div class="form-text">Mode compact membantu fokus saat layar sempit.</div>
                </div>
                <button class="btn btn-outline-primary" type="button" id="saveAdminPreferences">
                    <i class="bi bi-sliders me-1"></i>Terapkan Preferensi
                </button>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card-surface p-4 h-100">
                <h2 class="h5 mb-3">Status Akun</h2>
                <div class="d-flex flex-column gap-2">
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Peran</span>
                        <span class="fw-semibold">{{ $admin->is_owner ? 'Admin' : 'Owner Event' }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Status Persetujuan</span>
                        @if ($admin->is_approved)
                            <span class="badge bg-success">Disetujui</span>
                        @else
                            <span class="badge bg-warning text-dark">Menunggu</span>
                        @endif
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Disetujui Pada</span>
                        <span class="fw-semibold">
                            {{ $admin->approved_at ? $admin->approved_at->format('d/m/Y H:i') : '-' }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Terakhir Diperbarui</span>
                        <span class="fw-semibold">
                            {{ $admin->updated_at ? $admin->updated_at->format('d/m/Y H:i') : '-' }}
                        </span>
                    </div>
                </div>
                <div class="alert alert-info mt-3 mb-0">
                    <i class="bi bi-info-circle me-1"></i>Status owner event ditentukan oleh <strong>Admin CineTix</strong> melalui menu <strong>Persetujuan Owner Event</strong>.
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const themeKey = 'eventix-theme';
        const sidebarKey = 'eventix-admin-sidebar';
        const root = document.documentElement;
        const themeLight = document.getElementById('adminThemeLight');
        const themeDark = document.getElementById('adminThemeDark');
        const sidebarCompact = document.getElementById('adminSidebarCompact');
        const applyBtn = document.getElementById('saveAdminPreferences');
        const photoInput = document.getElementById('adminPhotoInput');
        const photoPreview = document.getElementById('adminPhotoPreview');
        const photoPreviewImg = document.getElementById('adminPhotoPreviewImg');
        const photoFallback = document.getElementById('adminPhotoFallback');

        const currentTheme = localStorage.getItem(themeKey) || 'light';
        if (themeLight && themeDark) {
            themeLight.checked = currentTheme === 'light';
            themeDark.checked = currentTheme === 'dark';
        }

        if (sidebarCompact) {
            sidebarCompact.checked = (localStorage.getItem(sidebarKey) || 'expanded') === 'compact';
        }

        const syncSidebarMode = (compact) => {
            document.body.classList.toggle('sidebar-compact', compact);
        };

        if (applyBtn) {
            applyBtn.addEventListener('click', () => {
                const nextTheme = themeDark && themeDark.checked ? 'dark' : 'light';
                localStorage.setItem(themeKey, nextTheme);
                root.setAttribute('data-theme', nextTheme);

                if (themeLight && themeDark) {
                    themeLight.checked = nextTheme === 'light';
                    themeDark.checked = nextTheme === 'dark';
                }

                const compact = !!(sidebarCompact && sidebarCompact.checked);
                localStorage.setItem(sidebarKey, compact ? 'compact' : 'expanded');
                syncSidebarMode(compact);

                // Sidebar tooltips and layout are initialized on load; reload for a clean sync.
                window.location.reload();
            });
        }

        if (photoInput && photoPreview) {
            photoInput.addEventListener('change', () => {
                const file = photoInput.files && photoInput.files[0];
                if (!file) {
                    photoPreview.classList.remove('is-pending');
                    return;
                }

                const reader = new FileReader();
                reader.onload = (event) => {
                    let img = photoPreviewImg;

                    if (!img) {
                        img = document.createElement('img');
                        img.id = 'adminPhotoPreviewImg';
                        img.alt = 'Preview foto profil baru';
                        photoPreview.innerHTML = '';
                        photoPreview.appendChild(img);
                    }

                    img.src = event.target.result;
                    photoPreview.classList.add('is-pending');

                    if (photoFallback) {
                        photoFallback.remove();
                    }
                };

                reader.readAsDataURL(file);
            });
        }
    })();
</script>
@endpush
