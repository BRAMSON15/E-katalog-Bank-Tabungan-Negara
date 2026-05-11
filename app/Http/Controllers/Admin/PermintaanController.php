<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permintaan;
use Illuminate\Http\Request;

class PermintaanController extends Controller
{
    public function index()
    {
        $permintaans = Permintaan::with(['user', 'details.barang'])->latest()->get();
        return view('admin.permintaan.index', compact('permintaans'));
    }

    public function show(Permintaan $permintaan)
    {
        $permintaan->load(['user', 'details.barang']);
        return view('admin.permintaan.show', compact('permintaan'));
    }

    public function verifikasi(Request $request, Permintaan $permintaan)
    {
        $request->validate(['status' => 'required|in:disetujui,ditolak']);

        if ($permintaan->status !== 'menunggu') {
            return back()->with('error', 'Permintaan sudah diproses.');
        }

        $permintaan->verifikasiPermintaan($request->status);
        $label = $request->status === 'disetujui' ? 'disetujui' : 'ditolak';
        return back()->with('success', "Permintaan berhasil {$label}.");
    }
}
