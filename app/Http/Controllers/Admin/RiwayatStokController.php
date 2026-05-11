<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StokLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class RiwayatStokController extends Controller
{
    public function index(Request $request)
    {
        $periode = $request->get('periode', 'bulan');

        // Data tabel — semua log terbaru
        $logs = StokLog::with('barang', 'permintaan.user')
            ->latest()
            ->paginate(15);

        // Rentang tanggal untuk chart
        [$labels, $masuk, $keluar] = $this->chartData($periode);

        return view('admin.riwayat-stok.index', compact('logs', 'labels', 'masuk', 'keluar', 'periode'));
    }

    public function exportPdf(Request $request)
    {
        $periode = $request->get('periode', 'bulan');
        $logs = StokLog::with('barang.kategori', 'permintaan.user')->latest()->get();
        [$labels, $masuk, $keluar] = $this->chartData($periode);

        return view('admin.riwayat-stok.print', compact('logs', 'labels', 'masuk', 'keluar', 'periode'));
    }

    public function exportExcel(Request $request)
    {
        $periode = $request->get('periode', 'bulan');
        $logs = StokLog::with('barang.kategori', 'permintaan.user')->latest()->get();
        [$labels, $masuk, $keluar] = $this->chartData($periode);

        $filename = 'laporan-riwayat-stok-' . date('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function() use ($logs, $masuk, $keluar) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM

            // Header
            fputcsv($file, ['LAPORAN RIWAYAT STOK BARANG - PT BANK TABUNGAN NEGARA']);
            fputcsv($file, ['Tanggal Cetak: ' . date('d/m/Y H:i')]);
            fputcsv($file, []);
            fputcsv($file, ['RINGKASAN']);
            fputcsv($file, ['Total Masuk', array_sum($masuk)]);
            fputcsv($file, ['Total Keluar', array_sum($keluar)]);
            fputcsv($file, ['Selisih Netto', array_sum($masuk) - array_sum($keluar)]);
            fputcsv($file, []);

            // Tabel Log
            fputcsv($file, ['Tanggal', 'Barang', 'Kategori', 'Tipe', 'Jumlah', 'Satuan', 'Keterangan', 'ID Permintaan']);

            foreach ($logs as $log) {
                fputcsv($file, [
                    $log->created_at->format('d/m/Y H:i'),
                    $log->barang->nama_barang,
                    $log->barang->kategori->nama_kategori ?? '-',
                    ucfirst($log->tipe),
                    $log->jumlah,
                    $log->barang->satuan,
                    $log->keterangan ?? '-',
                    $log->permintaan_id ?? '-'
                ]);
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    private function chartData(string $periode): array
    {
        $labels = $masuk = $keluar = [];

        match ($periode) {
            'hari'  => $this->perHari($labels, $masuk, $keluar),
            'bulan' => $this->perBulan($labels, $masuk, $keluar),
            'tahun' => $this->perTahun($labels, $masuk, $keluar),
            default => $this->perBulan($labels, $masuk, $keluar),
        };

        return [$labels, $masuk, $keluar];
    }

    // 30 hari terakhir
    private function perHari(array &$labels, array &$masuk, array &$keluar): void
    {
        for ($i = 29; $i >= 0; $i--) {
            $tgl = Carbon::today()->subDays($i);
            $labels[] = $tgl->format('d/m');
            $masuk[]  = StokLog::where('tipe', 'masuk')->whereDate('created_at', $tgl)->sum('jumlah');
            $keluar[] = StokLog::where('tipe', 'keluar')->whereDate('created_at', $tgl)->sum('jumlah');
        }
    }

    // 12 bulan terakhir
    private function perBulan(array &$labels, array &$masuk, array &$keluar): void
    {
        for ($i = 11; $i >= 0; $i--) {
            $bln = Carbon::today()->startOfMonth()->subMonths($i);
            $labels[] = $bln->translatedFormat('M Y');
            $masuk[]  = StokLog::where('tipe', 'masuk')
                ->whereYear('created_at', $bln->year)
                ->whereMonth('created_at', $bln->month)
                ->sum('jumlah');
            $keluar[] = StokLog::where('tipe', 'keluar')
                ->whereYear('created_at', $bln->year)
                ->whereMonth('created_at', $bln->month)
                ->sum('jumlah');
        }
    }

    // 5 tahun terakhir
    private function perTahun(array &$labels, array &$masuk, array &$keluar): void
    {
        for ($i = 4; $i >= 0; $i--) {
            $thn = Carbon::today()->year - $i;
            $labels[] = (string) $thn;
            $masuk[]  = StokLog::where('tipe', 'masuk')->whereYear('created_at', $thn)->sum('jumlah');
            $keluar[] = StokLog::where('tipe', 'keluar')->whereYear('created_at', $thn)->sum('jumlah');
        }
    }
}
