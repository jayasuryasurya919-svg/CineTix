@extends('admin.layouts.app')

@section('content')
    <div class="card-surface p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="h4 page-title mb-1">Tambah Ruang / Panggung</h1>
                <p class="text-muted mb-0">Isi ruang atau panggung yang dipakai untuk acara.</p>
            </div>
            <a class="btn btn-outline-light" href="{{ route('admin.studios.index') }}">Kembali</a>
        </div>
    </div>

    <div class="card-surface p-4">
        <form method="post" action="{{ route('admin.studios.store') }}">
            @csrf
            @include('admin.studio._form', ['studio' => null])
            <div class="d-flex gap-2 mt-3">
                <button class="btn btn-primary" type="submit">Simpan Ruang</button>
                <a class="btn btn-outline-light" href="{{ route('admin.studios.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection



