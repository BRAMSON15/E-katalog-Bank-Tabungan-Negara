<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Riwayat Stok</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 11px; padding: 20px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 3px solid #0066AE; padding-bottom: 10px; }
        .header h1 { font-size: 16px; color: #0066AE; margin-bottom: 5px; }
        .header h2 { font-size: 14px; color: #333; margin-bottom: 3px; }
        .header p { font-size: 10px; color: #666; }
        .info { margin-bottom: 15px; }
        .info table { width: 100%; }
        .info td { padding: 3px 0; }
        .info td:first-child { font-weight: bold; width: 150px; }
        .summary { margin-bottom: 20px; }
        .summary table { width: 100%; border-collapse: collapse; }
        .summary th, .summary td { padding: 8px; text-align: left; border: 1px solid #ddd; }
        .summary th { background: #0066AE; color: white; font-weight: bold; }
        .summary .total { background: #f0f4f8; font-weight: bold; }
        table.data { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.data th, table.data td { padding: 6px; text-align: left; border: 1px solid #ddd; font-size: 10px; }
        table.data th { background: #0066AE; color: white; font-weight: bold; }
        table.data tr:nth-child(even) { background: #f9f9f9; }
        .badge { padding: 2px 6px; border-radius: 3px; font-size: 9px; font-weight: bold; }
        .badge-masuk { background: #d4edda; color: #155724; }
        .badge-keluar { background: #f8d7da; color: #721c24; }
        .footer { margin-top: 30px; text-align: right; font-size: 10px; color: #666; }
        .no-print { display: block; text-align: center; margin: 20px 0; }
        @media print {
            .no-print { display: none !important; }
            body { padding: 10px; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()" style="padding:10px 20px;background:#0066AE;color:white;border:none;border-radius:5px;cursor:pointer;font-size:14px;">
            🖨️ Print / Save as PDF
        </button>
        <button onclick="window.close()" style="padding:10px 20px;background:#6c757d;color:white;border:none;border-radius:5px;cursor:pointer;font-size:14px;margin-left:10px;">
            ✖ Tutup
        </button>
        <p style="margin-top:10px;color:#666;font-size:12px;">Gunakan Ctrl+P atau tombol Print di atas, lalu pilih "Save as PDF" sebagai printer</p>
    </div>

    <div class="header">
        <h1>PT BANK TABUNGAN NEGARA (PERSERO) TBK</h1>
        <h2>LAPORAN RIWAYAT STOK BARANG</h2>
        <p>Periode: {{ $periode === 'hari' ? '30 Hari Terakhir' : ($periode === 'bulan' ? '12 Bulan Terakhir' : '5 Tahun Terakhir') }}</p>
        <p>Dicetak: {{ date('d/m/Y H:i') }} WIB</p>
    </div>

    <div class="summary">
        <table>
            <tr>
                <th>Total Masuk (periode)</th>
                <th>Total Keluar (periode)</th>
                <th>Selisih Netto</th>
            </tr>
            <tr class="total">
                <td>{{ array_sum($masuk) }} unit</td>
                <td>{{ array_sum($keluar) }} unit</td>
                <td>{{ array_sum($masuk) - array_sum($keluar) }} unit</td>
            </tr>
        </table>
    </div>

    <h3 style="margin-bottom:10px;color:#0066AE;">Log Pergerakan Stok</h3>
    <table class="data">
        <thead>
            <tr>
                <th style="width:12%;">Tanggal</th>
                <th style="width:25%;">Barang</th>
                <th style="width:15%;">Kategori</th>
                <th style="width:8%;">Tipe</th>
                <th style="width:8%;">Jumlah</th>
                <th style="width:22%;">Keterangan</th>
                <th style="width:10%;">ID Permintaan</th>
            </tr>
        </thead>
        <tbody>
        @forelse($logs as $log)
            <tr>
                <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $log->barang->nama_barang }}</td>
                <td>{{ $log->barang->kategori->nama_kategori ?? '-' }}</td>
                <td>
                    <span class="badge badge-{{ $log->tipe }}">{{ ucfirst($log->tipe) }}</span>
                </td>
                <td>{{ $log->jumlah }} {{ $log->barang->satuan }}</td>
                <td>{{ $log->keterangan ?? '-' }}</td>
                <td>{{ $log->permintaan_id ? '#' . $log->permintaan_id : '—' }}</td>
            </tr>
        @empty
            <tr><td colspan="7" style="text-align:center;padding:20px;color:#999;">Belum ada riwayat stok.</td></tr>
        @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Dokumen ini dicetak secara otomatis dari Sistem E-Katalog ATK</p>
        <p>&copy; {{ date('Y') }} PT Bank Tabungan Negara (Persero) Tbk</p>
    </div>
</body>
</html>
