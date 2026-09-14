<?php

namespace App\Imports;

use App\Models\MasterKecamatan;
use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Collection;

class MasterKecamatanImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        foreach ($rows->skip(1) as $row) {
            $kode = $row[0] ?? null;
            $nama = $row[1] ?? null;
            $status = $row[2] ?? null;
            $kodeKabupatenKota = $row[4] ?? null;
            $kodeBps = $row[6] ?? null;

            if (!$kode || !$nama) {
                continue;
            }

            if ((string) $kodeKabupatenKota !== '3312') {
                continue;
            }

            if ((string) $status !== 't') {
                continue;
            }

            MasterKecamatan::updateOrCreate(
                ['kode' => (string) $kode],
                [
                    'nama' => $nama,
                    'status' => $status,
                    'kode_kabupatenkota' => (string) $kodeKabupatenKota,
                    'kode_bps' => $kodeBps,
                ]
            );
        }
    }
}