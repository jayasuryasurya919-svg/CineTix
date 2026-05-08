@extends('admin.layouts.app')

@section('content')
    <div class="card-surface p-4 mb-4 admin-mail-hero">
        <div class="d-flex justify-content-between align-items-center mb-0">
            <div>
                <h1 class="page-title mb-1">Kirim Email Notifikasi Eventix</h1>
                <p class="text-muted mb-0">Admin web bisa mengirim email ke user, admin event, owner event, atau peserta event tertentu langsung dari halaman ini.</p>
            </div>
        </div>
    </div>

    <div class="card-surface p-4 admin-mail-form">
        <form method="post" action="{{ route('admin.notifications.send') }}">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Kategori Email</label>
                    <select name="category" id="category" class="form-select" required>
                        <option value="issue" {{ old('category', 'issue') === 'issue' ? 'selected' : '' }}>Kesalahan / Gangguan</option>
                        <option value="cancel" {{ old('category') === 'cancel' ? 'selected' : '' }}>Acara Dibatalkan</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Target Penerima</label>
                    <select name="audience" id="audience" class="form-select" required>
                        <option value="all_accounts" {{ old('audience', 'all_accounts') === 'all_accounts' ? 'selected' : '' }}>Semua Akun Eventix</option>
                        <option value="all_users" {{ old('audience') === 'all_users' || old('audience') === 'all' ? 'selected' : '' }}>Semua User</option>
                        <option value="all_admins" {{ old('audience') === 'all_admins' ? 'selected' : '' }}>Semua Admin & Owner Event</option>
                        <option value="owners" {{ old('audience') === 'owners' ? 'selected' : '' }}>Owner Event Saja</option>
                        <option value="admins" {{ old('audience') === 'admins' ? 'selected' : '' }}>Admin Event Saja</option>
                        <option value="booked_event" {{ old('audience') === 'booked_event' ? 'selected' : '' }}>Hanya User yang Sudah Memesan Event</option>
                    </select>
                </div>

                <div class="col-12" id="eventWrap" style="{{ old('audience') === 'booked_event' ? '' : 'display:none;' }}">
                    <label class="form-label">Pilih Event</label>
                    <select name="event_id" id="event_id" class="form-select">
                        <option value="">Pilih Event</option>
                        @foreach ($events as $event)
                            <option value="{{ $event->id }}" {{ (string) old('event_id') === (string) $event->id ? 'selected' : '' }}>
                                {{ $event->judul }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6" id="recipientModeWrap" style="{{ old('audience') === 'booked_event' ? '' : 'display:none;' }}">
                    <label class="form-label">Penerima di Event</label>
                    <select name="recipient_mode" id="recipient_mode" class="form-select">
                        <option value="all" {{ old('recipient_mode', 'all') === 'all' ? 'selected' : '' }}>Semua user yang memesan event ini</option>
                        <option value="single" {{ old('recipient_mode') === 'single' ? 'selected' : '' }}>Pilih 1 user tertentu</option>
                    </select>
                </div>

                <div class="col-md-6" id="userWrap" style="{{ old('recipient_mode') === 'single' ? '' : 'display:none;' }}">
                    <label class="form-label">Pilih User</label>
                    <select name="user_id" id="user_id" class="form-select">
                        <option value="">Pilih User</option>
                    </select>
                </div>

                <div class="col-12">
                    <div id="eventRecipientHint" class="small text-muted"></div>
                </div>

                <div class="col-12">
                    <label class="form-label">Judul (opsional)</label>
                    <input type="text" class="form-control" name="title" value="{{ old('title') }}" placeholder="Contoh: Informasi Penting Event">
                </div>

                <div class="col-12">
                    <label class="form-label">Pesan Email</label>
                    <textarea name="message" rows="5" class="form-control" placeholder="Contoh: Mohon maaf, sesi jam 20:00 dibatalkan karena kendala teknis." required>{{ old('message') }}</textarea>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4 admin-mail-actions">
                <button class="btn btn-primary" type="submit">Kirim Email</button>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light">Batal</a>
            </div>
        </form>
    </div>

    <style>
        .admin-mail-hero,
        .admin-mail-form{
            border-radius:24px;
            border-color:rgba(148,163,184,.16);
        }
        .admin-mail-hero{
            background:
                radial-gradient(circle at top right, rgba(59,130,246,.08), transparent 34%),
                linear-gradient(150deg, color-mix(in srgb, var(--adm-surface) 98%, #1d4ed8 2%), var(--adm-surface));
        }
        @media (max-width: 767.98px){
            .admin-mail-actions{flex-direction:column}
            .admin-mail-actions .btn{width:100%}
        }
    </style>

    <script>
        (function () {
            const audience = document.getElementById('audience');
            const eventWrap = document.getElementById('eventWrap');
            const recipientModeWrap = document.getElementById('recipientModeWrap');
            const recipientMode = document.getElementById('recipient_mode');
            const userWrap = document.getElementById('userWrap');
            const userSelect = document.getElementById('user_id');
            const eventSelect = document.getElementById('event_id');
            const usersByEvent = @json($eventUsersMap ?? []);
            const statsByEvent = @json($eventBookingStatsMap ?? []);
            const oldUserId = @json((string) old('user_id', ''));
            const hint = document.getElementById('eventRecipientHint');

            const fillUsers = () => {
                if (!userSelect || !eventSelect) return;
                const eventId = eventSelect.value;
                const users = usersByEvent[eventId] || [];

                userSelect.innerHTML = '<option value=\"\">Pilih User</option>';
                users.forEach((u) => {
                    const opt = document.createElement('option');
                    opt.value = String(u.id);
                    opt.textContent = `${u.name} (${u.email})`;
                    if (oldUserId && String(u.id) === oldUserId) {
                        opt.selected = true;
                    }
                    userSelect.appendChild(opt);
                });

                if (hint) {
                    const stats = statsByEvent[eventId];
                    if (!eventId) {
                        hint.textContent = '';
                    } else if (stats) {
                        hint.textContent = `Pemesanan event ini: total ${stats.total}, akun user ${stats.with_account}, tanpa akun ${stats.without_account}. Hanya pemesanan dengan akun yang bisa dikirim notifikasi langsung.`;
                    } else {
                        hint.textContent = 'Belum ada pemesanan untuk event ini.';
                    }
                }
            };

            const syncRecipient = () => {
                const isBookedEvent = audience && audience.value === 'booked_event';
                if (recipientModeWrap) recipientModeWrap.style.display = isBookedEvent ? '' : 'none';
                if (userWrap) userWrap.style.display = (isBookedEvent && recipientMode && recipientMode.value === 'single') ? '' : 'none';
            };

            const sync = () => {
                if (!audience || !eventWrap) return;
                const isBookedEvent = audience.value === 'booked_event';
                eventWrap.style.display = isBookedEvent ? '' : 'none';
                syncRecipient();
            };

            if (eventSelect) {
                eventSelect.addEventListener('change', fillUsers);
                fillUsers();
            }

            if (recipientMode) {
                recipientMode.addEventListener('change', syncRecipient);
            }

            if (audience) {
                audience.addEventListener('change', sync);
                sync();
            }
        })();
    </script>
@endsection
