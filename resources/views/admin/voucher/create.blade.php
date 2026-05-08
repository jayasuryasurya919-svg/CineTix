@extends('admin.layouts.app')

@section('title', 'Buat Voucher')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card-surface">
                <div class="card-header border-0 py-3 bg-transparent">
                    <div class="d-flex align-items-center">
                        <a href="{{ route('admin.vouchers.index') }}" class="btn btn-sm btn-outline-secondary me-3">
                            <i class="bi bi-arrow-left"></i>
                        </a>
                        <h5 class="mb-0"><i class="bi bi-ticket-perforated text-warning me-2"></i>Buat Voucher Baru</h5>
                    </div>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.vouchers.store') }}">
                        @include('admin.voucher._form')

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('admin.vouchers.index') }}" class="btn btn-outline-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-2"></i>Simpan Voucher
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
