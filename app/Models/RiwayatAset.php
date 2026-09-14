<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatAset extends Model
{
    protected $table = 'riwayat_aset';

    protected $fillable = [
        'aset_id',
        'user_id',
        'aksi',
        'field',
        'nilai_lama',
        'nilai_baru',
        'keterangan',
        'sk_nomor',
        'lokasi_lama',
        'lokasi_baru',
        'kondisi_lama',
        'kondisi_baru'
    ];

    public function aset()
    {
        return $this->belongsTo(Aset::class)->withTrashed();
    }

   
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}