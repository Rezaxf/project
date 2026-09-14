<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Aset;
use App\Models\RiwayatAset;
use App\Models\MasterKecamatan;
use App\Models\MasterDesa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AsetApiController extends Controller
{
    public function showBySku($sku)
    {
        $aset = Aset::with('fotos')
            ->where('kode_sku', $sku)
            ->first();

        if (!$aset) {
            return response()->json([
                'success' => false,
                'message' => 'Aset tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Aset ditemukan',
            'data' => $aset,
        ]);
    }

    public function showById($id)
    {
        $aset = Aset::with('fotos')->find($id);

        if (!$aset) {
            return response()->json([
                'success' => false,
                'message' => 'Aset tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Aset ditemukan',
            'data' => $aset,
        ]);
    }

    public function updateKondisi(Request $request, $id)
    {
        $request->validate([
            'kondisi' => 'required|string|in:Baik,Perbaikan,Rusak',
        ]);

        $aset = Aset::find($id);

        if (!$aset) {
            return response()->json([
                'success' => false,
                'message' => 'Aset tidak ditemukan',
            ], 404);
        }

        $nilaiLama = $aset->kondisi;
        $nilaiBaru = $request->kondisi;

        if ((string) $nilaiLama !== (string) $nilaiBaru) {
            RiwayatAset::create([
                'aset_id' => $aset->id,
                'user_id' => Auth::id() ?? 1,
                'aksi' => 'Update Kondisi dari Mobile',
                'field' => 'kondisi',
                'nilai_lama' => $nilaiLama,
                'nilai_baru' => $nilaiBaru,
            ]);

            $aset->kondisi = $nilaiBaru;
            $aset->save();
        }

        $aset->load('fotos');

        return response()->json([
            'success' => true,
            'message' => 'Kondisi aset berhasil diperbarui',
            'data' => $aset,
        ]);
    }

    public function mobileUpdate(Request $request, $id)
    {
        $aset = Aset::find($id);

        if (!$aset) {
            return response()->json([
                'success' => false,
                'message' => 'Aset tidak ditemukan',
            ], 404);
        }

        $validated = $request->validate([
            'nama_barang' => 'nullable|string|max:255',
            'kode_barang' => 'nullable|string|max:255',
            'kode_sku' => 'nullable|string|max:255',
            'nup' => 'nullable|string|max:255',
            'spesifikasi' => 'nullable|string',
            'merk_tipe' => 'nullable|string|max:255',
            'jumlah' => 'nullable|numeric',
            'harga' => 'nullable|numeric',
            'cara_perolehan' => 'nullable|string|max:255',
            'jenis_barang' => 'nullable|string|max:255',
            'kecamatan' => 'nullable|string|max:255',
            'desa' => 'nullable|string|max:255',
            'kondisi' => 'nullable|string|in:Baik,Perbaikan,Rusak',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'tanggal_perolehan' => 'nullable|date',
        ]);

        foreach ($validated as $field => $value) {
            $nilaiLama = $aset->$field;

            if ((string) $nilaiLama !== (string) $value) {
                RiwayatAset::create([
                    'aset_id' => $aset->id,
                    'user_id' => Auth::id() ?? 1,
                    'aksi' => 'Update dari Mobile',
                    'field' => $field,
                    'nilai_lama' => $nilaiLama,
                    'nilai_baru' => $value,
                ]);

                $aset->$field = $value;
            }
        }

        $aset->save();
        $aset->load('fotos');

        return response()->json([
            'success' => true,
            'message' => 'Data aset berhasil diperbarui dari mobile',
            'data' => $aset,
        ]);
    }

    public function nearby(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'radius' => 'nullable|numeric|min:0.1',
        ]);

        $userLat = (float) $request->latitude;
        $userLng = (float) $request->longitude;
        $radius = (float) ($request->radius ?? 5);

        $asetList = Aset::whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

        $hasil = $asetList
            ->map(function ($aset) use ($userLat, $userLng) {
                $distance = $this->haversineDistance(
                    $userLat,
                    $userLng,
                    (float) $aset->latitude,
                    (float) $aset->longitude
                );

                return [
                    'id' => $aset->id,
                    'nama_barang' => $aset->nama_barang,
                    'kode_barang' => $aset->kode_barang,
                    'kode_sku' => $aset->kode_sku,
                    'nup' => $aset->nup,
                    'spesifikasi' => $aset->spesifikasi,
                    'merk_tipe' => $aset->merk_tipe,
                    'jumlah' => $aset->jumlah,
                    'harga' => $aset->harga,
                    'cara_perolehan' => $aset->cara_perolehan,
                    'jenis_barang' => $aset->jenis_barang,
                    'kecamatan' => $aset->kecamatan,
                    'desa' => $aset->desa,
                    'kondisi' => $aset->kondisi,
                    'latitude' => (float) $aset->latitude,
                    'longitude' => (float) $aset->longitude,
                    'tanggal_perolehan' => $aset->tanggal_perolehan,
                    'distance_km' => round($distance, 2),
                ];
            })
            ->filter(function ($aset) use ($radius) {
                return $aset['distance_km'] <= $radius;
            })
            ->sortBy('distance_km')
            ->values();

        return response()->json([
            'success' => true,
            'message' => 'Aset terdekat berhasil diambil',
            'radius_km' => $radius,
            'total' => $hasil->count(),
            'data' => $hasil,
        ]);
    }

    public function kecamatanOptions()
{
    $kecamatans = MasterKecamatan::orderBy('nama')
        ->pluck('nama')
        ->values();

    return response()->json([
        'success' => true,
        'message' => 'Data kecamatan berhasil diambil',
        'data' => $kecamatans,
    ]);
}

public function desaByKecamatan(Request $request)
{
    $request->validate([
        'kecamatan' => 'required|string',
    ]);

    $namaKecamatan = trim($request->kecamatan);

    $kecamatan = MasterKecamatan::whereRaw('LOWER(nama) = ?', [
        strtolower($namaKecamatan)
    ])->first();

    if (!$kecamatan) {
        return response()->json([
            'success' => false,
            'message' => 'Kecamatan tidak ditemukan',
            'data' => [],
        ], 404);
    }

    $desas = MasterDesa::where('kode_kecamatan', $kecamatan->kode)
        ->orderBy('nama')
        ->pluck('nama')
        ->values();

    return response()->json([
        'success' => true,
        'message' => 'Data desa berhasil diambil',
        'data' => $desas,
    ]);
}
    private function haversineDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371;

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) *
            cos(deg2rad($lat2)) *
            sin($dLon / 2) *
            sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}