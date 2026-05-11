@extends('layouts.app')
@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('user.permintaan.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
    <div class="page-heading mb-0"><i class="bi bi-file-text me-2"></i>Detail Permintaan #{{ $permintaan->id }}</div>
</div>

<div class="row g-4">
    <!-- Status Card -->
    <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm overflow-hidden">
            <div class="card-header bg-white d-flex align-items-center gap-2 py-3 border-bottom">
                <i class="bi bi-info-circle text-primary"></i> 
                <span class="fw-bold">Status Permintaan</span>
            </div>
            <div class="card-body text-center py-5">
                @if($permintaan->status === 'menunggu')
                    <div class="status-icon-wrapper amber mb-4">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-1">Sedang Diproses</h5>
                    <p class="text-muted small px-3">Permintaan Anda sedang ditinjau oleh admin gudang.</p>
                @elseif($permintaan->status === 'disetujui')
                    <div class="status-icon-wrapper green mb-4">
                        <i class="bi bi-check-lg"></i>
                    </div>
                    <h5 class="fw-bold text-success mb-1">Permintaan Disetujui</h5>
                    <p class="text-muted small px-3">Silakan hubungi bagian gudang untuk pengambilan barang.</p>
                @else
                    <div class="status-icon-wrapper red mb-4">
                        <i class="bi bi-x-lg"></i>
                    </div>
                    <h5 class="fw-bold text-danger mb-1">Permintaan Ditolak</h5>
                    <p class="text-muted small px-3">Maaf, permintaan Anda belum dapat disetujui saat ini.</p>
                @endif

                <div class="mt-4 px-3 text-start">
                    <div class="p-3 rounded bg-light border-start border-4 border-primary">
                        <div class="text-muted small text-uppercase fw-bold mb-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">Waktu Pengajuan</div>
                        <div class="fw-bold text-dark">{{ \Carbon\Carbon::parse($permintaan->tgl_permintaan)->format('d F Y, H:i') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detail Barang -->
    <div class="col-md-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white d-flex align-items-center gap-2 py-3 border-bottom">
                <i class="bi bi-box-seam text-primary"></i> 
                <span class="fw-bold">Barang yang Diminta</span>
            </div>
            <div class="card-body p-0">
                <div class="p-4 bg-light border-bottom">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="text-muted small text-uppercase fw-bold mb-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">Nama Peminta</div>
                            <div class="fw-bold text-dark fs-6">{{ $permintaan->nama_peminta ?? '-' }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-muted small text-uppercase fw-bold mb-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">Divisi / Bagian</div>
                            <div class="fw-bold text-dark fs-6">{{ $permintaan->divisi ?? '-' }}</div>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 py-3">#</th>
                                <th>Nama Barang</th>
                                <th class="text-center">Jumlah</th>
                                <th>Satuan</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($permintaan->details as $d)
                            <tr>
                                <td class="ps-4 text-muted">{{ $loop->iteration }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $d->barang->nama_barang }}</div>
                                    <div class="category-badge mt-1" style="font-size: 0.6rem;">
                                        {{ $d->barang->kategori->nama_kategori }}
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border px-3 py-2 fw-bold fs-6">{{ $d->quantity }}</span>
                                </td>
                                <td class="text-muted">{{ $d->barang->satuan }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .category-badge {
        display: inline-block;
        padding: 0.15rem 0.6rem;
        background: var(--btn-blue-light);
        color: var(--btn-blue);
        border-radius: 20px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .status-icon-wrapper {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        font-size: 2.2rem;
        box-shadow: 0 10px 20px rgba(0,0,0,0.05);
    }
    .status-icon-wrapper.amber { background: #fff8e1; color: #ffa000; }
    .status-icon-wrapper.green { background: #e8f5e9; color: #2e7d32; }
    .status-icon-wrapper.red   { background: #fdecea; color: #d32f2f; }
</style>
@endsection
