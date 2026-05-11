<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Kategori;

class KatalogController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::with('barangs')->get();
        $barangs   = Barang::with('kategori')->get();
        return view('user.katalog', compact('kategoris', 'barangs'));
    }
}
