<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Permintaan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang    = Barang::count();
        $stokHabis      = Barang::where('stok', 0)->count();
        $totalPermintaan = Permintaan::count();
        $menunggu       = Permintaan::where('status', 'menunggu')->count();
        $permintaanTerbaru = Permintaan::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalBarang', 'stokHabis', 'totalPermintaan', 'menunggu', 'permintaanTerbaru'
        ));
    }
}
