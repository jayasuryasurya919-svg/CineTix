@extends('admin.layouts.app')

@section('content')
    <div class="card-surface p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="h4 page-title mb-1">Tambah Tempat Acara</h1>
                <p class="text-muted mb-0">Isi lokasi utama tempat acara diselenggarakan.</p>
            </div>
            <a class="btn btn-outline-light" href="{{ route('admin.venues.index') }}">Kembali</a>
        </div>
    </div>

    <div class="card-surface p-4">
        <form method="post" action="{{ route('admin.venues.store') }}">
            @csrf
            @include('admin.venue._form', ['venue' => null])
            <div class="d-flex gap-2 mt-3">
                <button class="btn btn-primary" type="submit">Simpan Tempat Acara</button>
                <a class="btn btn-outline-light" href="{{ route('admin.venues.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection



