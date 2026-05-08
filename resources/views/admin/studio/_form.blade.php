@php
    $studio = $studio ?? null;

    $value = function ($key, $default = '') use ($studio) {
        return old($key, $studio?->{$key} ?? $default);
    };
@endphp

<div class="mb-3">
    <label class="form-label">Nama Ruang / Panggung</label>
    <input class="form-control" name="nama" value="{{ $value('nama') }}" placeholder="Contoh: Ballroom A, Hall Utama, Panggung Outdoor, Room 1" required>
</div>
<div class="mb-3">
    <label class="form-label">Tempat Acara</label>
    <div class="studio-select-wrap">
        <div class="studio-select-label">Pilih lokasi induk</div>
        <select class="form-select studio-select" name="venue_id">
            <option value="">Pilih Tempat Acara</option>
            @foreach ($venues as $venue)
                <option value="{{ $venue->id }}" {{ (string) old('venue_id', $studio?->venue_id) === (string) $venue->id ? 'selected' : '' }}>
                    {{ $venue->nama }} - {{ $venue->kota }}
                </option>
            @endforeach
        </select>
    </div>
</div>
<div class="mb-3">
    <label class="form-label">Keterangan</label>
    <textarea class="form-control" name="keterangan" rows="3" placeholder="Contoh: kapasitas 500 orang, indoor, panggung utama, VIP area">{{ $value('keterangan') }}</textarea>
</div>

<style>
    .studio-select-wrap {
        border: 1px solid var(--adm-border);
        border-radius: 14px;
        padding: 0.75rem;
        background: color-mix(in srgb, var(--adm-surface) 96%, transparent);
    }
    .studio-select-label {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: var(--adm-muted);
        margin-bottom: 0.45rem;
    }
    .studio-select {
        min-height: 46px;
        border-radius: 12px;
        font-weight: 600;
    }
</style>





