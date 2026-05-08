@extends('admin.layouts.app')

@section('content')
    <div class="card-surface p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="h4 page-title mb-1">Tambah Acara</h1>
                <p class="text-muted mb-0">Isi data inti acara, lalu simpan.</p>
            </div>
            <a class="btn btn-outline-light" href="{{ route('admin.events.index') }}">Kembali</a>
        </div>
    </div>

    <div class="card-surface p-4">
        <form method="post" action="{{ route('admin.events.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.event._form', ['event' => null])
            <div class="d-flex flex-wrap gap-2 mt-3">
                <button class="btn btn-primary" type="submit">Simpan Acara</button>
                <a class="btn btn-outline-light" href="{{ route('admin.events.index') }}">Batal</a>
            </div>
        </form>
    </div>

    <style>
        .card-surface.p-4{
            border-radius:24px;
            border-color:rgba(148, 163, 184, 0.16);
        }
        @media (max-width: 767.98px) {
            .card-surface.p-4 {
                padding: 1rem !important;
            }
            .card-surface .btn {
                width: 100%;
            }
        }
    </style>
@endsection
