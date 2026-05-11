<?php
namespace Database\Seeders;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'username'    => 'admin',
            'nama_bidang' => '',
            'role'        => 'admin',
            'password'    => Hash::make('admin123'),
        ]);

        User::create([
            'username'    => 'lantai1',
            'nama_bidang' => 'Bidang Lantai 1',
            'lantai'      => '1',
            'role'        => 'user',
            'password'    => Hash::make('user123'),
        ]);

        User::create([
            'username'    => 'lantai2',
            'nama_bidang' => 'Bidang Lantai 2',
            'lantai'      => '2',
            'role'        => 'user',
            'password'    => Hash::make('user123'),
        ]);

        $kertas = Kategori::create(['nama_kategori' => 'Kertas & Buku']);
        $alat   = Kategori::create(['nama_kategori' => 'Alat Tulis']);
        $arsip  = Kategori::create(['nama_kategori' => 'Perlengkapan Arsip']);

        Barang::insert([
            ['kategori_id' => $kertas->id, 'nama_barang' => 'Kertas HVS A4 80gr', 'satuan' => 'rim', 'stok' => 50, 'deskripsi' => 'Kertas HVS ukuran A4', 'created_at' => now(), 'updated_at' => now()],
            ['kategori_id' => $kertas->id, 'nama_barang' => 'Buku Tulis 58 lembar', 'satuan' => 'pcs', 'stok' => 100, 'deskripsi' => null, 'created_at' => now(), 'updated_at' => now()],
            ['kategori_id' => $alat->id,   'nama_barang' => 'Pulpen Ballpoint', 'satuan' => 'pcs', 'stok' => 200, 'deskripsi' => null, 'created_at' => now(), 'updated_at' => now()],
            ['kategori_id' => $alat->id,   'nama_barang' => 'Pensil 2B', 'satuan' => 'pcs', 'stok' => 150, 'deskripsi' => null, 'created_at' => now(), 'updated_at' => now()],
            ['kategori_id' => $alat->id,   'nama_barang' => 'Spidol Whiteboard', 'satuan' => 'pcs', 'stok' => 30, 'deskripsi' => null, 'created_at' => now(), 'updated_at' => now()],
            ['kategori_id' => $arsip->id,  'nama_barang' => 'Map Plastik', 'satuan' => 'pcs', 'stok' => 80, 'deskripsi' => null, 'created_at' => now(), 'updated_at' => now()],
            ['kategori_id' => $arsip->id,  'nama_barang' => 'Stapler + Isi', 'satuan' => 'set', 'stok' => 20, 'deskripsi' => null, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
