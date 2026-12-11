<?php

namespace App\Http\Controllers;

use App\Models\Aset;

class DashboardController extends Controller
{
    public function index()
    {
        $asets = Aset::all();

        // ================= TOTAL =================
        $totalAset = $asets->count();

        // ================= KONDISI =================
        $asetBaik = $asets->where('kondisi', 'Baik')->count();
        $asetRusak = $asets->where('kondisi', 'Rusak')->count();
        $asetPerbaikan = $asets->where('kondisi', 'Perbaikan')->count();

        // ================= TOTAL NILAI =================
        // 🔥 Fix Typo Perhitungan Harga x Jumlah
        $totalHarga = $asets->sum(function ($item) {
            return $item->harga * ($item->jumlah ?? 1);
        });

        // ================= CHART JENIS =================
        $chartJenis = $asets->groupBy('jenis_barang')
            ->map(function ($item) {
                return $item->count();
            });

        // ================= CHART KONDISI =================
        $kondisiChart = [
            'Baik' => $asetBaik,
            'Rusak' => $asetRusak,
            'Perbaikan' => $asetPerbaikan,
        ];

    
        $chartRuangan = $asets->groupBy('ruangan')
            ->map(function ($item) {
                return $item->count();
            });

        
        $asetPerRuangan = $asets->groupBy('ruangan')
            ->map(function ($item, $key) {
                return [
                    'ruangan' => $key ?? 'Belum Diisi',
                    'jumlah' => $item->count(),
                ];
            })
            ->sortByDesc('jumlah')
            ->values();

        return view('dashboard', compact(
            'totalAset',
            'asetBaik',
            'asetRusak',
            'asetPerbaikan',
            'totalHarga',
            'chartJenis',
            'kondisiChart',
            'chartRuangan',
            'asetPerRuangan'
        ));
    }
}