@extends('layouts.app')
@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('admin.permintaan.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
    <div class="page-heading mb-0"><i class="bi bi-file-text me-2"></i>Detail Permintaan #{{ $permintaan->id }}</div>
</div>

<div class="row g-4">
    <!-- Info & Verifikasi -->
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header d-flex align-items-center gap-2 py-3">
                <i class="bi bi-person-badge" style="color:var(--btn-blue)"></i> Informasi Pemohon
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <td class="text-muted small">Username</td>
                        <td class="fw-bold" style="color: var(--btn-blue)">{{ $permintaan->user->username }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted small">Nama Peminta</td>
                        <td class="fw-bold">{{ $permintaan->nama_peminta ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted small">Divisi / Bagian</td>
                        <td class="fw-bold">{{ $permintaan->divisi ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted small">Tanggal Permintaan</td>
                        <td>{{ \Carbon\Carbon::parse($permintaan->tgl_permintaan)->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted small">Status</td>
                        <td><span class="badge badge-{{ $permintaan->status }}">{{ ucfirst($permintaan->status) }}</span></td>
                    </tr>
                </table>
            </div>
        </div>

        @if($permintaan->status === 'menunggu')
        <div class="card" style="border-top: 3px solid var(--btn-blue);">
            <div class="card-header d-flex align-items-center gap-2 py-3">
                <i class="bi bi-shield-check" style="color:var(--btn-blue)"></i> Verifikasi Permintaan
            </div>
            <div class="card-body">
                <p class="text-muted small mb-3">Tinjau daftar barang sebelum memverifikasi permintaan ini.</p>
                <form method="POST" action="{{ route('admin.permintaan.verifikasi', $permintaan) }}">
                    @csrf
                    <div class="d-grid gap-2">
                        <button type="submit" name="status" value="disetujui" class="btn btn-success"
                                onclick="return confirm('Setujui permintaan ini? Stok akan dikurangi otomatis.')"> 
                            <i class="bi bi-check-lg me-1"></i>Setujui Permintaan
                        </button>
                        <button type="submit" name="status" value="ditolak" class="btn btn-outline-danger"
                                onclick="return confirm('Tolak permintaan ini?')">
                            <i class="bi bi-x-lg me-1"></i>Tolak Permintaan
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @else
        <div class="card">
            <div class="card-body text-center py-4">
                @if($permintaan->status === 'disetujui')
                    <div class="bg-success-subtle p-3 rounded-circle d-inline-block mb-3">
                        <i class="bi bi-check-lg fs-1 text-success"></i>
                    </div>
                    <div class="fw-bold text-success fs-5">Permintaan Disetujui</div>
                @else
                    <div class="bg-danger-subtle p-3 rounded-circle d-inline-block mb-3">
                        <i class="bi bi-x-lg fs-1 text-danger"></i>
                    </div>
                    <div class="fw-bold text-danger fs-5">Permintaan Ditolak</div>
                @endif
                <p class="text-muted small mt-2 mb-0">Permintaan ini sudah diproses dan tidak dapat diubah lagi.</p>
            </div>
        </div>
        @endif
    </div>

    <!-- Tabel Barang -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex align-items-center gap-2 py-3">
                <i class="bi bi-box-seam" style="color:var(--btn-blue)"></i> Daftar Barang yang Diminta
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">#</th>
                            <th>Gambar</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th class="text-center">Qty</th>
                            <th>Satuan</th>
                            <th>Sisa Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($permintaan->details as $d)
                        <tr>
                            <td class="ps-3">{{ $loop->iteration }}</td>
                            <td>
                                <img src="{{ $d->barang->gambar_url }}" class="rounded shadow-sm border" style="width: 50px; height: 50px; object-fit: cover;">
                            </td>
                            <td>
                                <div class="fw-bold">{{ $d->barang->nama_barang }}</div>
                                <small class="text-muted">{{ $d->barang->kategori->nama_kategori }}</small>
                            </td>
                            <td>
                                <span class="badge" style="background:var(--btn-blue-light);color:var(--btn-blue);">
                                    {{ $d->barang->kategori->nama_kategori }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border px-3 py-2 fs-6">{{ $d->quantity }}</span>
                            </td>
                            <td>{{ $d->barang->satuan }}</td>
                            <td>
                                @if($d->barang->stok == 0)
                                    <span class="badge bg-danger">Habis</span>
                                @elseif($d->barang->stok <= 10)
                                    <span class="badge bg-warning text-dark">{{ $d->barang->stok }}</span>
                                @else
                                    <span class="badge bg-success">{{ $d->barang->stok }}</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
