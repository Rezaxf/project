<?php

namespace App\Exports;

use App\Models\Aset;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AsetExport implements FromQuery, WithHeadings, WithMapping
{
    public function query()
    {
        return Aset::query()->select([
            'nama_barang',
            'kode_barang',
            'kode_sku',
            'jenis_barang',
            'merk_tipe',
            'jumlah',
            'harga',
            'tanggal_perolehan',
            'gedung',
            'lantai',
            'ruangan',
            'kondisi',
        ]);
    }

    public function headings(): array
    {
        return [
            'Nama Barang',
            'Kode Barang',
            'Kode SKU',
            'Jenis Barang',
            'Merk / Tipe',
            'Jumlah',
            'Harga',
            'Tanggal Perolehan',
            'Gedung',
            'Lantai',
            'Ruangan',
            'Kondisi',
        ];
    }

    public function map($aset): array
    {
        return [
            $aset->nama_barang,
            $aset->kode_barang,
            $aset->kode_sku,
            $aset->jenis_barang,
            $aset->merk_tipe,
            $aset->jumlah,
            $aset->harga,
            $aset->tanggal_perolehan,
            $aset->gedung,
            $aset->lantai,
            $aset->ruangan,
            $aset->kondisi,
        ];
    }
}