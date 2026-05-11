@extends('layouts.app')
@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card blue">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="fs-4 fw-bold">{{ $permintaans->count() }}</div>
                    <div class="small opacity-75">Total Permintaan</div>
                </div>
                <i class="bi bi-send fs-1 opacity-25"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card amber">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="fs-4 fw-bold">{{ $permintaans->where('status', 'menunggu')->count() }}</div>
                    <div class="small opacity-75">Menunggu Verifikasi</div>
                </div>
                <i class="bi bi-hourglass-split fs-1 opacity-25"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card green">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="fs-4 fw-bold">{{ $permintaans->where('status', 'disetujui')->count() }}</div>
                    <div class="small opacity-75">Telah Disetujui</div>
                </div>
                <i class="bi bi-check-circle fs-1 opacity-25"></i>
            </div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-table me-2 text-primary"></i>Riwayat Permintaan</h5>
    <a href="{{ route('user.permintaan.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm">
        <i class="bi bi-plus-lg me-1"></i>Buat Permintaan baru
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3">#</th>
                        <th>Tanggal</th>
                        <th>Jumlah Item</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($permintaans as $p)
                    <tr>
                        <td class="ps-4">{{ $loop->iteration }}</td>
                        <td>
                            <div class="fw-bold">{{ \Carbon\Carbon::parse($p->tgl_permintaan)->format('d M Y') }}</div>
                            <!-- <small class="text-muted">{{ \Carbon\Carbon::parse($p->tgl_permintaan)->diffForHumans() }}</small> -->
                        </td>
                        <td>
                            <span class="badge bg-light text-primary border px-3">{{ $p->details->count() }} item</span>
                        </td>
                        <td>
                            @if($p->status === 'menunggu')
                                <span class="badge rounded-pill badge-menunggu px-3 py-2"><i class="bi bi-hourglass-split me-1"></i>Menunggu</span>
                            @elseif($p->status === 'disetujui')
                                <span class="badge rounded-pill badge-disetujui px-3 py-2"><i class="bi bi-check-circle-fill me-1"></i>Disetujui</span>
                            @else
                                <span class="badge rounded-pill badge-ditolak px-3 py-2"><i class="bi bi-x-circle-fill me-1"></i>Ditolak</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('user.permintaan.show', $p) }}" class="btn btn-sm btn-white border shadow-sm rounded-pill px-3">
                                <i class="bi bi-search me-1"></i>Detail
                            </a>
                        </td>
                    </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-5">
                        <div class="mb-3">
                            <i class="bi bi-inbox text-muted opacity-25" style="font-size: 4rem;"></i>
                        </div>
                        <h6 class="text-muted fw-semibold">Belum Ada Permintaan</h6>
                        <p class="text-muted small mb-3">Anda belum pernah membuat permintaan barang ATK.</p>
                        <a href="{{ route('user.permintaan.create') }}" class="btn btn-primary rounded-pill px-4">
                            <i class="bi bi-plus-lg me-1"></i>Buat Sekarang
                        </a>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
