<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Permintaan;
use App\Models\DetailPermintaan;
use Illuminate\Http\Request;

class PermintaanController extends Controller
{
    public function index()
    {
        $permintaans = Permintaan::with('details.barang')
            ->where('user_id', auth()->id())
            ->latest()->get();
        return view('user.permintaan.index', compact('permintaans'));
    }

    public function create(Request $request)
    {
        $barangs = Barang::with('kategori')->where('stok', '>', 0)->get();
        $selected_barang_id = $request->barang_id;
        return view('user.permintaan.create', compact('barangs', 'selected_barang_id'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id'   => 'required|array|min:1',
            'barang_id.*' => 'exists:barangs,id',
            'quantity'    => 'required|array',
            'quantity.*'  => 'integer|min:1',
            'nama_peminta'=> 'required|string|max:255',
            'divisi'      => 'required|string|max:255',
        ]);

        $permintaan = Permintaan::create([
            'user_id'        => auth()->id(),
            'tgl_permintaan' => now()->toDateString(),
            'status'         => 'menunggu',
            'nama_peminta'   => $request->nama_peminta,
            'divisi'         => $request->divisi,
        ]);

        foreach ($request->barang_id as $i => $barangId) {
            $qty = $request->quantity[$i] ?? 1;
            $barang = Barang::findOrFail($barangId);

            if ($barang->stok < $qty) {
                $permintaan->delete();
                return back()->withErrors(['stok' => "Stok {$barang->nama_barang} tidak mencukupi."]);
            }

            DetailPermintaan::create([
                'permintaan_id' => $permintaan->id,
                'barang_id'     => $barangId,
                'quantity'      => $qty,
            ]);
        }

        return redirect()->route('user.permintaan.index')->with('success', 'Permintaan berhasil dikirim.');
    }

    public function show(Permintaan $permintaan)
    {
        if ($permintaan->user_id !== auth()->id()) abort(403);
        $permintaan->load('details.barang');
        return view('user.permintaan.show', compact('permintaan'));
    }
}
