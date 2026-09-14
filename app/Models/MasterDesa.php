<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterDesa extends Model
{
    protected $fillable = [
        'kode',
        'nama',
        'status',
        'kode_kecamatan',
        'kode_bps',
    ];
}