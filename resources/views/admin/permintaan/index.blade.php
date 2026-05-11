@extends('layouts.app')
@section('content')
<div class="page-heading"><i class="bi bi-clipboard-check me-2"></i>Daftar Permintaan</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-3">#</th>
                    <th>Username</th>
                    <th>Tanggal</th>
                    <th>Jumlah Item</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($permintaans as $p)
                <tr>
                    <td class="ps-3">{{ $loop->iteration }}</td>
                    <td>{{ $p->user->username }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->tgl_permintaan)->format('d/m/Y') }}</td>
                    <td>{{ $p->details->count() }} item</td>
                    <td><span class="badge badge-{{ $p->status }}">{{ ucfirst($p->status) }}</span></td>
                    <td>
                        <a href="{{ route('admin.permintaan.show', $p) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye me-1"></i>Detail
                        </a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada permintaan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
