<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StokLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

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

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set judul dokumen
        $sheet->setCellValue('A1', 'LAPORAN RIWAYAT STOK BARANG - PT BANK TABUNGAN NEGARA');
        $sheet->mergeCells('A1:H1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('0066AE');
        $sheet->getStyle('A1')->getFont()->getColor()->setRGB('FFFFFF');

        // Tanggal cetak
        $sheet->setCellValue('A2', 'Tanggal Cetak: ' . date('d/m/Y H:i'));
        $sheet->mergeCells('A2:H2');
        $sheet->getStyle('A2')->getFont()->setItalic(true);

        // Ringkasan
        $sheet->setCellValue('A4', 'RINGKASAN');
        $sheet->getStyle('A4')->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle('A4')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('E8F2FB');

        $sheet->setCellValue('A5', 'Total Masuk');
        $sheet->setCellValue('B5', array_sum($masuk));
        $sheet->setCellValue('A6', 'Total Keluar');
        $sheet->setCellValue('B6', array_sum($keluar));
        $sheet->setCellValue('A7', 'Selisih Netto');
        $sheet->setCellValue('B7', array_sum($masuk) - array_sum($keluar));

        // Style untuk ringkasan
        $sheet->getStyle('A5:B7')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        $sheet->getStyle('A5:A7')->getFont()->setBold(true);
        $sheet->getStyle('B5:B7')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

        // Header tabel
        $headers = ['Tanggal', 'Barang', 'Kategori', 'Tipe', 'Jumlah', 'Satuan', 'Keterangan', 'ID Permintaan'];
        $row = 9;
        
        $columns = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];
        foreach ($headers as $index => $header) {
            $sheet->setCellValue($columns[$index] . $row, $header);
        }

        // Style header tabel
        $sheet->getStyle('A9:H9')->getFont()->setBold(true);
        $sheet->getStyle('A9:H9')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('0066AE');
        $sheet->getStyle('A9:H9')->getFont()->getColor()->setRGB('FFFFFF');
        $sheet->getStyle('A9:H9')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A9:H9')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        // Data tabel
        $row = 10;
        foreach ($logs as $log) {
            $sheet->setCellValue('A' . $row, $log->created_at->format('d/m/Y H:i'));
            $sheet->setCellValue('B' . $row, $log->barang->nama_barang);
            $sheet->setCellValue('C' . $row, $log->barang->kategori->nama_kategori ?? '-');
            $sheet->setCellValue('D' . $row, ucfirst($log->tipe));
            $sheet->setCellValue('E' . $row, $log->jumlah);
            $sheet->setCellValue('F' . $row, $log->barang->satuan);
            $sheet->setCellValue('G' . $row, $log->keterangan ?? '-');
            $sheet->setCellValue('H' . $row, $log->permintaan_id ?? '-');

            // Warna baris bergantian
            if ($row % 2 == 0) {
                $sheet->getStyle('A' . $row . ':H' . $row)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('F8FBFF');
            }

            // Warna berdasarkan tipe
            if ($log->tipe == 'masuk') {
                $sheet->getStyle('D' . $row)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('ECFDF5');
                $sheet->getStyle('D' . $row)->getFont()->getColor()->setRGB('065F46');
            } else {
                $sheet->getStyle('D' . $row)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('FEF2F2');
                $sheet->getStyle('D' . $row)->getFont()->getColor()->setRGB('991B1B');
            }

            $row++;
        }

        // Border untuk semua data
        $lastRow = $row - 1;
        $sheet->getStyle('A9:H' . $lastRow)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        // Alignment untuk kolom angka
        $sheet->getStyle('E10:E' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle('H10:H' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Auto width untuk semua kolom
        foreach (range('A', 'H') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Set tinggi baris header
        $sheet->getRowDimension(1)->setRowHeight(25);
        $sheet->getRowDimension(9)->setRowHeight(20);

        $filename = 'laporan-riwayat-stok-' . date('Y-m-d') . '.xlsx';

        // Output file
        $writer = new Xlsx($spreadsheet);
        
        return response()->streamDownload(function() use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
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
