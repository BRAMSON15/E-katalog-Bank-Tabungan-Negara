<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokLog extends Model
{
    protected $fillable = ['barang_id', 'permintaan_id', 'tipe', 'jumlah', 'keterangan'];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function permintaan()
    {
        return $this->belongsTo(Permintaan::class);
    }
}
