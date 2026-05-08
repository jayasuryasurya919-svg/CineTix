@extends('admin.layouts.app')

@section('title', 'Edit Voucher')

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
                        <h5 class="mb-0">
                            <i class="bi bi-ticket-perforated text-warning me-2"></i>
                            Edit Voucher: <span class="text-primary">{{ $voucher->code }}</span>
                        </h5>
                    </div>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.vouchers.update', $voucher) }}">
                        @csrf
                        @method('PUT')
                        @include('admin.voucher._form')

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('admin.vouchers.index') }}" class="btn btn-outline-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-2"></i>Update Voucher
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card-surface mt-4">
                <div class="card-header border-0 py-3 bg-transparent">
                    <h6 class="mb-0"><i class="bi bi-graph-up-arrow me-2 text-info"></i>Informasi Penggunaan</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center">
                            <h3 class="text-primary mb-1">{{ $voucher->used_count }}</h3>
                            <small class="text-muted">Sudah Digunakan</small>
                        </div>
                        <div class="col-md-4 text-center">
                            <h3 class="text-success mb-1">{{ $voucher->usage_limit - $voucher->used_count }}</h3>
                            <small class="text-muted">Sisa Kuota</small>
                        </div>
                        <div class="col-md-4 text-center">
                            <h3 class="text-info mb-1">{{ $voucher->usage_limit }}</h3>
                            <small class="text-muted">Total Limit</small>
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar {{ $voucher->used_count >= $voucher->usage_limit ? 'bg-danger' : 'bg-success' }}"
                                 style="width: {{ min(100, ($voucher->used_count / $voucher->usage_limit) * 100) }}%">
                            </div>
                        </div>
                        <small class="text-muted mt-1 d-block">
                            {{ round(($voucher->used_count / $voucher->usage_limit) * 100, 1) }}% terpakai
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
