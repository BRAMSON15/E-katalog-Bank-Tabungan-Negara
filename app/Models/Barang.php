<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $fillable = ['kategori_id', 'nama_barang', 'satuan', 'stok', 'deskripsi', 'gambar'];
    protected $appends = ['gambar_url'];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function getGambarUrlAttribute()
    {
        if ($this->gambar) {
            return asset('storage/barang/' . $this->gambar);
        }
        return asset('images/no-image.png');
    }

    public function detailPermintaans()
    {
        return $this->hasMany(DetailPermintaan::class);
    }

    public function kurangiStok(int $qty): void
    {
        $this->decrement('stok', $qty);
    }
}
