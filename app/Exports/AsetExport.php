<?php

namespace App\Exports;

use App\Models\Aset;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AsetExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Aset::select(
            'nama_barang',
            'kode_barang',
            'kode_sku',
            'jenis_barang',
            'merk_tipe',
            'jumlah',
            'harga',
            'tanggal_perolehan',
            'kecamatan',
            'desa',
            'kondisi'
        )->get();
    }

    public function headings(): array
    {
        return [
            'Nama Barang',
            'Kode Barang',
            'SKU',
            'Jenis Barang',
            'Merk/Tipe',
            'Jumlah',
            'Harga',
            'Tanggal Perolehan',
            'Kecamatan',
            'Desa',
            'Kondisi'
        ];
    }
}