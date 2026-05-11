<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\StokLog;

class Permintaan extends Model
{
    protected $fillable = ['user_id', 'tgl_permintaan', 'status', 'catatan', 'nama_peminta', 'divisi'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(DetailPermintaan::class);
    }

    public function verifikasiPermintaan(string $status): void
    {
        $this->update(['status' => $status]);

        if ($status === 'disetujui') {
            foreach ($this->details as $detail) {
                $detail->barang->kurangiStok($detail->quantity);
                StokLog::create([
                    'barang_id'     => $detail->barang_id,
                    'permintaan_id' => $this->id,
                    'tipe'          => 'keluar',
                    'jumlah'        => $detail->quantity,
                    'keterangan'    => 'Permintaan #' . $this->id . ' disetujui',
                ]);
            }
        }
    }
}
