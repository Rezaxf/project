<?php

namespace App\Imports;

use App\Models\MasterDesa;
use App\Models\MasterKecamatan;
use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Collection;

class MasterDesaImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        $kodeKecamatanWonogiri = MasterKecamatan::pluck('kode')->toArray();

        foreach ($rows->skip(1) as $row) {
            $kode = $row[0] ?? null;
            $nama = $row[1] ?? null;
            $status = $row[2] ?? null;
            $kodeKecamatan = $row[4] ?? null;
            $kodeBps = $row[6] ?? null;

            if (!$kode || !$nama || !$kodeKecamatan) {
                continue;
            }

            if (!in_array((string) $kodeKecamatan, $kodeKecamatanWonogiri)) {
                continue;
            }

            if ((string) $status !== 't') {
                continue;
            }

            MasterDesa::updateOrCreate(
                ['kode' => (string) $kode],
                [
                    'nama' => $nama,
                    'status' => $status,
                    'kode_kecamatan' => (string) $kodeKecamatan,
                    'kode_bps' => $kodeBps,
                ]
            );
        }
    }
}