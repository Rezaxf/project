<?php

namespace App\Imports;

use App\Models\Aset;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithCustomCsvSettings;
use Carbon\Carbon;

class AsetImport implements ToModel, WithHeadingRow, WithCustomCsvSettings
{
    public function getCsvSettings(): array
    {
        return [
            'delimiter' => ';'
        ];
    }

    public function model(array $row)
    {
        // ===== AMANKAN HARGA =====
        $hargaRaw = $row['harga'] ?? 0;
        $hargaRaw = preg_replace('/[^0-9.,]/', '', $hargaRaw);
        $hargaRaw = str_replace('.', '', $hargaRaw);
        $hargaFinal = str_replace(',', '.', $hargaRaw);

        // ===== DETEKSI SKU OTOMATIS =====
        $sku = null;
        foreach ($row as $key => $value) {
            if (str_contains(strtolower($key), 'sku')) {
                $sku = $value;
                break;
            }
        }

        // ===== KONVERSI TANGGAL PEROLEHAN =====
        // Mendukung format: DD/MM/YYYY, DD-MM-YYYY, YYYY-MM-DD
        $tanggal = null;
        $rawDate = $row['tanggal_perolehan'] ?? null;
        if (!empty($rawDate)) {
            try {
                $rawDate = str_replace(['/', '.'], '-', trim($rawDate));
                // Cek apakah format DD-MM-YYYY
                if (preg_match('/^(\d{2})-(\d{2})-(\d{4})$/', $rawDate, $m)) {
                    $tanggal = Carbon::createFromFormat('d-m-Y', $rawDate)->format('Y-m-d');
                } else {
                    $tanggal = Carbon::parse($rawDate)->format('Y-m-d');
                }
            } catch (\Exception $e) {
                $tanggal = null;
            }
        }

        // ===== NORMALISASI KONDISI =====
        $kondisiValid = ['Baik', 'Rusak', 'Perbaikan'];
        $kondisi = null;
        $rawKondisi = $row['kondisi'] ?? null;
        if (!empty($rawKondisi)) {
            // Cari kondisi yang cocok (case-insensitive)
            foreach ($kondisiValid as $k) {
                if (strtolower(trim($rawKondisi)) === strtolower($k)) {
                    $kondisi = $k;
                    break;
                }
            }
        }

        return new Aset([
            'kode_barang'       => $row['kode_barang'] ?? null,
            'nama_barang'       => $row['nama_barang'] ?? null,
            'kode_sku'          => $sku,
            'nup'               => isset($row['nup']) ? (int) $row['nup'] : (isset($row['no_reg']) ? (int) $row['no_reg'] : 0),
            'merk_tipe'         => $row['merk_tipe'] ?? null,
            'jumlah'            => isset($row['jumlah']) ? (int) $row['jumlah'] : 1,
            'harga'             => (float) $hargaFinal,
            'spesifikasi'       => $row['spesifikasi'] ?? null,
            'cara_perolehan'    => $row['cara_perolehan'] ?? null,
            'tanggal_perolehan' => $tanggal,
            'jenis_barang'      => $row['jenis_barang'] ?? null,
            'kondisi'           => $kondisi,
            'gedung'            => !empty($row['gedung']) ? $row['gedung'] : 'Gedung A10',
            'lantai'            => $row['lantai'] ?? null,
            'ruangan'           => $row['ruangan'] ?? null,
            'pj_ruangan'        => $row['pj_ruangan'] ?? null,
        ]);
    }
}