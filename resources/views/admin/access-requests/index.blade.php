@extends('admin.layouts.app')

@section('content')
    <div class="card-surface p-4 mb-4">
        <h1 class="h4 page-title mb-1">Persetujuan Owner Event</h1>
        <p class="text-muted mb-0">Admin CineTix menyetujui atau menolak pengajuan akun yang ingin menjadi owner event.</p>
    </div>

    <div class="card-surface p-4 mb-4">
        <h2 class="h5 mb-3">Pengajuan Menunggu ({{ $pendingAdmins->count() }})</h2>
        @if($pendingAdmins->isEmpty())
            <div class="text-muted">Tidak ada pengajuan yang menunggu.</div>
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Diajukan</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pendingAdmins as $candidate)
                            <tr>
                                <td class="fw-semibold">{{ $candidate->name }}</td>
                                <td>{{ $candidate->email }}</td>
                                <td>{{ $candidate->created_at?->format('d M Y H:i') }}</td>
                                <td class="text-end">
                                    <div class="d-inline-flex align-items-center gap-2">
                                        <form method="post" action="{{ route('admin.access-requests.approve', $candidate) }}" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn btn-sm btn-outline-success" type="submit">
                                                <i class="bi bi-check-lg"></i>Setujui
                                            </button>
                                        </form>
                                        <form method="post" action="{{ route('admin.access-requests.reject', $candidate) }}" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="approval_note" value="Pengajuan owner event ditolak oleh Admin CineTix.">
                                            <button class="btn btn-sm btn-outline-danger btn-action-delete" type="submit">
                                                <i class="bi bi-x-lg"></i>Tolak
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="card-surface p-4">
        <h2 class="h5 mb-3">Riwayat Keputusan Terbaru</h2>
        @if($recentDecisionAdmins->isEmpty())
            <div class="text-muted">Belum ada riwayat keputusan.</div>
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentDecisionAdmins as $candidate)
                            <tr>
                                <td class="fw-semibold">{{ $candidate->name }}</td>
                                <td>{{ $candidate->email }}</td>
                                <td>
                                    @if($candidate->is_approved)
                                        <span class="badge bg-success">Disetujui</span>
                                    @else
                                        <span class="badge bg-danger">Ditolak</span>
                                    @endif
                                </td>
                                <td class="text-muted">{{ $candidate->approval_note ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <style>
        @media (max-width: 767.98px) {
            .card-surface.p-4 {
                padding: 1rem !important;
            }
            .d-inline-flex.align-items-center.gap-2 {
                width: 100%;
                flex-direction: column;
                align-items: stretch !important;
            }
            .d-inline-flex.align-items-center.gap-2 form,
            .d-inline-flex.align-items-center.gap-2 .btn {
                width: 100%;
            }
        }
    </style>
@endsection
