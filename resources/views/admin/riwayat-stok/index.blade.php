@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="page-heading mb-0"><i class="bi bi-bar-chart-line me-2"></i>Riwayat Stok Barang</div>
    <div class="d-flex gap-2">
        <div class="dropdown">
            <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-download me-1"></i>Export Laporan
            </button>
            <ul class="dropdown-menu">
                <li>
                    <a class="dropdown-item" href="{{ route('admin.riwayat-stok.export-pdf', ['periode' => $periode]) }}" target="_blank">
                        <i class="bi bi-file-pdf text-danger me-2"></i>Print to PDF
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="{{ route('admin.riwayat-stok.export-excel', ['periode' => $periode]) }}">
                        <i class="bi bi-file-earmark-spreadsheet text-success me-2"></i>Export Excel (.xlsx)
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item" href="javascript:window.print()">
                        <i class="bi bi-printer me-2"></i>Print Halaman Ini
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>

<!-- Filter Periode -->
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('admin.riwayat-stok.index') }}" class="d-flex align-items-center gap-3">
            <span class="text-muted small fw-semibold">Tampilkan per:</span>
            <div class="btn-group">
                <a href="{{ route('admin.riwayat-stok.index', ['periode' => 'hari']) }}"
                   class="btn btn-sm {{ $periode === 'hari' ? 'btn-primary' : 'btn-outline-primary' }}">
                    Hari (30 hari)
                </a>
                <a href="{{ route('admin.riwayat-stok.index', ['periode' => 'bulan']) }}"
                   class="btn btn-sm {{ $periode === 'bulan' ? 'btn-primary' : 'btn-outline-primary' }}">
                    Bulan (12 bulan)
                </a>
                <a href="{{ route('admin.riwayat-stok.index', ['periode' => 'tahun']) }}"
                   class="btn btn-sm {{ $periode === 'tahun' ? 'btn-primary' : 'btn-outline-primary' }}">
                    Tahun (5 tahun)
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Chart -->
<div class="card mb-4">
    <div class="card-header d-flex align-items-center gap-2 py-3">
        <i class="bi bi-bar-chart-fill" style="color:var(--btn-blue)"></i>
        Grafik Pergerakan Stok —
        <span class="text-muted fw-normal small">
            {{ $periode === 'hari' ? '30 Hari Terakhir' : ($periode === 'bulan' ? '12 Bulan Terakhir' : '5 Tahun Terakhir') }}
        </span>
        <div class="ms-auto d-flex gap-3 small">
            <span><span style="display:inline-block;width:12px;height:12px;background:#0066AE;border-radius:2px;"></span> Masuk</span>
            <span><span style="display:inline-block;width:12px;height:12px;background:#E31E24;border-radius:2px;"></span> Keluar</span>
        </div>
    </div>
    <div class="card-body">
        <div style="position: relative; height: 350px;">
            <canvas id="stokChart"></canvas>
        </div>
    </div>
</div>

<!-- Ringkasan -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card blue">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="fs-2 fw-bold">{{ array_sum($masuk) }}</div>
                    <div class="opacity-75 small mt-1">Total Masuk (periode)</div>
                </div>
                <i class="bi bi-arrow-down-circle fs-1 opacity-25"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card red">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="fs-2 fw-bold">{{ array_sum($keluar) }}</div>
                    <div class="opacity-75 small mt-1">Total Keluar (periode)</div>
                </div>
                <i class="bi bi-arrow-up-circle fs-1 opacity-25"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card green">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="fs-2 fw-bold">{{ array_sum($masuk) - array_sum($keluar) }}</div>
                    <div class="opacity-75 small mt-1">Selisih Netto</div>
                </div>
                <i class="bi bi-arrow-left-right fs-1 opacity-25"></i>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Log -->
<div class="card">
    <div class="card-header d-flex align-items-center gap-2 py-3">
        <i class="bi bi-journal-text" style="color:var(--btn-blue)"></i> Log Pergerakan Stok
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-3">Tanggal</th>
                    <th>Barang</th>
                    <th>Tipe</th>
                    <th>Jumlah</th>
                    <th>Keterangan</th>
                    <th>Permintaan</th>
                </tr>
            </thead>
            <tbody>
            @forelse($logs as $log)
                <tr>
                    <td class="ps-3 text-muted small">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <div class="fw-semibold">{{ $log->barang->nama_barang }}</div>
                        <small class="text-muted">{{ $log->barang->kategori->nama_kategori ?? '-' }}</small>
                    </td>
                    <td>
                        @if($log->tipe === 'masuk')
                            <span class="badge bg-success"><i class="bi bi-arrow-down me-1"></i>Masuk</span>
                        @else
                            <span class="badge bg-danger"><i class="bi bi-arrow-up me-1"></i>Keluar</span>
                        @endif
                    </td>
                    <td><strong>{{ $log->jumlah }}</strong> {{ $log->barang->satuan }}</td>
                    <td class="text-muted small">{{ $log->keterangan ?? '-' }}</td>
                    <td>
                        @if($log->permintaan)
                            <a href="{{ route('admin.permintaan.show', $log->permintaan) }}" class="btn btn-sm btn-outline-primary">
                                #{{ $log->permintaan_id }}
                            </a>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-5">
                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>Belum ada riwayat stok.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($logs->hasPages())
    <div class="card-footer bg-white border-top-0 pt-0 pb-3 px-3">
        <div class="pagination-wrapper">
            {{ $logs->appends(['periode' => $periode])->links() }}
        </div>
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<style>
/* Fix oversized pagination icons */
.pagination svg {
    width: 1.25rem;
    height: 1.25rem;
}
.pagination-wrapper .pagination {
    margin-bottom: 0;
    justify-content: center;
}
.page-item.active .page-link {
    background-color: var(--btn-blue);
    border-color: var(--btn-blue);
}
.page-link {
    color: var(--btn-blue);
    padding: 0.5rem 0.85rem;
}
@media print {
    .sidebar, .topbar, .btn, .dropdown, .page-heading, .card-header { display: none !important; }
    .main-content { margin: 0 !important; padding: 20px !important; }
    .card { box-shadow: none !important; border: 1px solid #ddd !important; page-break-inside: avoid; margin-bottom: 20px !important; }
    body { background: white !important; }
    .stat-card { page-break-inside: avoid; }
}
</style>
<script>
const ctx = document.getElementById('stokChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: @json($labels),
        datasets: [
            {
                label: 'Masuk',
                data: @json($masuk),
                backgroundColor: 'rgba(0, 102, 174, 0.8)',
                borderColor: '#0066AE',
                borderWidth: 1,
                borderRadius: 4,
            },
            {
                label: 'Keluar',
                data: @json($keluar),
                backgroundColor: 'rgba(227, 30, 36, 0.8)',
                borderColor: '#E31E24',
                borderWidth: 1,
                borderRadius: 4,
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: ctx => ` ${ctx.dataset.label}: ${ctx.parsed.y} unit`
                }
            }
        },
        scales: {
            x: {
                grid: { display: false },
                ticks: { 
                    font: { size: 11 },
                    maxRotation: 45,
                    minRotation: 0
                }
            },
            y: {
                beginAtZero: true,
                grid: { color: '#eef2f7' },
                ticks: {
                    stepSize: 1,
                    font: { size: 11 },
                    callback: function(value) {
                        return Number.isInteger(value) ? value : '';
                    }
                }
            }
        }
    }
});
</script>
@endsection
