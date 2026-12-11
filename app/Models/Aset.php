<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Aset extends Model
{
    use HasFactory, SoftDeletes;

    // 🔥 INI PENYEBABNYA: Daftar kolom yang diizinkan untuk diisi harus lengkap!
    protected $fillable = [
        'nama_barang',
        'kode_barang',
        'kode_sku',
        'nup',
        'merk_tipe',
        'jumlah',
        'harga',
        'spesifikasi',
        'cara_perolehan',
        'tanggal_perolehan',
        'jenis_barang',
        'kondisi',
        'gedung',
        'lantai',
        'ruangan',
        'pj_ruangan'
    ];

    /**
     * Relasi ke foto aset
     */
    public function fotos()
    {
        return $this->hasMany(AsetFoto::class);
    }

    /**
     * Relasi ke riwayat aset
     */
    public function riwayats()
    {
        return $this->hasMany(RiwayatAset::class);
    }
}