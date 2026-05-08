@php
    $jadwal = $jadwal ?? null;

    $value = function ($key, $default = '') use ($jadwal) {
        return old($key, $jadwal?->{$key} ?? $default);
    };
@endphp

<div class="mb-3">
    <label class="form-label">Event</label>
    <select class="form-select " name="event_id" id="event_id" required>
        <option value="">Pilih Event</option>
        @foreach ($events as $event)
            <option value="{{ $event->id }}" data-durasi="{{ $event->durasi }}" {{ (string) $value('event_id') === (string) $event->id ? 'selected' : '' }}>
                {{ $event->judul }}
            </option>
        @endforeach
    </select>
    <div class="text-muted small mt-1">Jam selesai akan otomatis dihitung dari durasi Event.</div>
</div>
<div class="mb-3">
    <label class="form-label">Studio</label>
    <select class="form-select " name="studio_id" required>
        <option value="">Pilih Studio</option>
        @foreach ($studios as $studio)
            <option value="{{ $studio->id }}" {{ (string) $value('studio_id') === (string) $studio->id ? 'selected' : '' }}>
                {{ $studio->nama }}{{ $studio->venue ? ' - ' . $studio->venue->nama : '' }}
            </option>
        @endforeach
    </select>
</div>
<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Tanggal</label>
        <input class="form-control " type="date" name="tanggal" value="{{ $value('tanggal') }}" required>
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Jam Mulai</label>
        <input class="form-control " type="time" name="jam_mulai" id="jam_mulai" value="{{ $value('jam_mulai') }}" required>
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Jam Selesai</label>
        <input class="form-control " type="time" name="jam_selesai" id="jam_selesai" value="{{ $value('jam_selesai') }}">
    </div>
</div>
<div class="mb-3">
    <label class="form-label">Harga Tiket</label>
    <input class="form-control " type="number" name="harga_tiket" min="0" value="{{ $value('harga_tiket') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Maks Kuota Tiket per Sesi</label>
    <input class="form-control " type="number" name="max_tiket_regular" min="1" value="{{ $value('max_tiket_regular', 100) }}" required>
    <div class="text-muted small mt-1">Wajib diisi. Contoh: 100, 250, atau 500 tiket per sesi.</div>
</div>

<style>
    .form-label { font-weight: 700; }
    .form-control,
    .form-select {
        min-height: 50px;
        border-radius: 16px;
    }
</style>

<script>
    (function () {
        const EventSelect = document.getElementById('event_id');
        const startInput = document.getElementById('jam_mulai');
        const endInput = document.getElementById('jam_selesai');

        const calculateEnd = () => {
            const option = EventSelect?.selectedOptions?.[0];
            const duration = option ? parseInt(option.dataset.durasi || '0', 10) : 0;
            const start = startInput?.value;
            if (!duration || !start) return;

            const [h, m] = start.split(':').map(Number);
            if (Number.isNaN(h) || Number.isNaN(m)) return;

            const total = h * 60 + m + duration;
            const endH = Math.floor(total / 60) % 24;
            const endM = total % 60;
            endInput.value = `${String(endH).padStart(2, '0')}:${String(endM).padStart(2, '0')}`;
        };

        if (EventSelect) EventSelect.addEventListener('change', calculateEnd);
        if (startInput) startInput.addEventListener('change', calculateEnd);
        if (startInput) startInput.addEventListener('keyup', calculateEnd);
    })();
</script>
