@extends('layouts.app')
@section('content')
<div class="page-heading"><i class="bi bi-speedometer2 me-2"></i>Dashboard</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="stat-card blue">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="fs-2 fw-bold">{{ $totalBarang }}</div>
                    <div class="opacity-75 small mt-1">Total Barang</div>
                </div>
                <i class="bi bi-archive fs-1 opacity-25"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card red">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="fs-2 fw-bold">{{ $stokHabis }}</div>
                    <div class="opacity-75 small mt-1">Stok Habis</div>
                </div>
                <i class="bi bi-exclamation-triangle fs-1 opacity-25"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card green">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="fs-2 fw-bold">{{ $totalPermintaan }}</div>
                    <div class="opacity-75 small mt-1">Total Permintaan</div>
                </div>
                <i class="bi bi-clipboard-check fs-1 opacity-25"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card amber">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="fs-2 fw-bold">{{ $menunggu }}</div>
                    <div class="opacity-75 small mt-1">Menunggu Verifikasi</div>
                </div>
                <i class="bi bi-hourglass-split fs-1 opacity-25"></i>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Permintaan Terbaru -->
<div class="card">
    <div class="card-header d-flex align-items-center gap-2 py-3">
        <i class="bi bi-clock-history" style="color:var(--btn-blue)"></i>
        Permintaan Terbaru
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-3">#</th>
                    <th>Username</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($permintaanTerbaru as $p)
                <tr>
                    <td class="ps-3">{{ $p->id }}</td>
                    <td>{{ $p->user->username }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->tgl_permintaan)->format('d/m/Y') }}</td>
                    <td><span class="badge badge-{{ $p->status }}">{{ ucfirst($p->status) }}</span></td>
                    <td>
                        <a href="{{ route('admin.permintaan.show', $p) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye me-1"></i>Detail
                        </a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada permintaan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
