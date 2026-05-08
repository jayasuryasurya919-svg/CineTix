@php
    $value = function ($key, $default = '') use ($venue) {
        return old($key, $venue?->{$key} ?? $default);
    };
@endphp

<div class="mb-3">
    <label class="form-label">Nama Tempat Acara</label>
    <input class="form-control" name="nama" value="{{ $value('nama') }}" placeholder="Contoh: ICE BSD, Jakarta Convention Center, Hall Serbaguna Kota" required>
</div>
<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Kota</label>
        <input class="form-control" name="kota" value="{{ $value('kota') }}" placeholder="Contoh: Jakarta, Bandung, Surabaya" required>
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Latitude</label>
        <input class="form-control" name="latitude" value="{{ $value('latitude') }}" placeholder="-6.175392">
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Longitude</label>
        <input class="form-control" name="longitude" value="{{ $value('longitude') }}" placeholder="106.827153">
    </div>
</div>
<div class="mb-3">
    <label class="form-label">Alamat</label>
    <input class="form-control" name="alamat" value="{{ $value('alamat') }}" placeholder="Contoh: Jl. Jenderal Gatot Subroto No. 1">
</div>
<div class="form-check mb-3">
    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" {{ $value('is_active', true) ? 'checked' : '' }}>
    <label class="form-check-label" for="is_active">Aktifkan tempat acara ini</label>
</div>



