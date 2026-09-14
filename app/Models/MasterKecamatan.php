<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterKecamatan extends Model
{
    protected $fillable = [
        'kode',
        'nama',
        'status',
        'kode_kabupatenkota',
        'kode_bps',
    ];
}