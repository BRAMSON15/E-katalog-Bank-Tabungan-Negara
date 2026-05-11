<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\StokLog;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        
        $query = Barang::with('kategori');
        
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                  ->orWhereHas('kategori', function($q2) use ($search) {
                      $q2->where('nama_kategori', 'like', "%{$search}%");
                  });
            });
        }
        
        $barangs   = $query->latest()->get();
        $kategoris = Kategori::withCount('barangs')->get();
        
        return view('admin.barang.index', compact('barangs', 'kategoris', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'nama_barang' => 'required|string|max:150',
            'satuan'      => 'required|string|max:50',
            'stok'        => 'required|integer|min:0',
            'deskripsi'   => 'nullable|string',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('barang', $filename, 'public');
            $data['gambar'] = $filename;
        }

        $barang = Barang::create($data);

        if ($barang->stok > 0) {
            StokLog::create([
                'barang_id'  => $barang->id,
                'tipe'       => 'masuk',
                'jumlah'     => $barang->stok,
                'keterangan' => 'Stok awal barang baru',
            ]);
        }

        return back()->with('success', 'Barang berhasil ditambahkan.');
    }

    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'nama_barang' => 'required|string|max:150',
            'satuan'      => 'required|string|max:50',
            'stok'        => 'required|integer|min:0',
            'deskripsi'   => 'nullable|string',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($barang->gambar && \Storage::disk('public')->exists('barang/' . $barang->gambar)) {
                \Storage::disk('public')->delete('barang/' . $barang->gambar);
            }

            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('barang', $filename, 'public');
            $data['gambar'] = $filename;
        }

        $stokLama = $barang->stok;
        $stokBaru = (int) $request->stok;
        $barang->update($data);

        if ($stokBaru !== $stokLama) {
            $selisih = abs($stokBaru - $stokLama);
            StokLog::create([
                'barang_id'  => $barang->id,
                'tipe'       => $stokBaru > $stokLama ? 'masuk' : 'keluar',
                'jumlah'     => $selisih,
                'keterangan' => 'Penyesuaian stok oleh admin',
            ]);
        }

        return back()->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        // Hapus gambar jika ada
        if ($barang->gambar && \Storage::disk('public')->exists('barang/' . $barang->gambar)) {
            \Storage::disk('public')->delete('barang/' . $barang->gambar);
        }

        $barang->delete();
        return back()->with('success', 'Barang berhasil dihapus.');
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'exists:barangs,id'
        ]);

        $barangs = Barang::whereIn('id', $request->ids)->get();
        
        foreach ($barangs as $barang) {
            if ($barang->gambar && \Storage::disk('public')->exists('barang/' . $barang->gambar)) {
                \Storage::disk('public')->delete('barang/' . $barang->gambar);
            }
        }

        $count = Barang::whereIn('id', $request->ids)->delete();
        
        return back()->with('success', "{$count} barang berhasil dihapus.");
    }
}
