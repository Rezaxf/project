<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AsetController;
use App\Http\Controllers\RiwayatAsetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Models\Aset;
use App\Imports\AsetImport;
use Maatwebsite\Excel\Facades\Excel;

/*
|--------------------------------------------------------------------------
| Public Route
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Protected Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Fitur Scan QR
    |--------------------------------------------------------------------------
    */
    Route::get('/scan-qr', function () {
        return view('scan-qr');
    })->name('scan-qr');

    /*
    |--------------------------------------------------------------------------
    | Manajemen User & Role (Khusus Admin)
    |--------------------------------------------------------------------------
    */
    Route::get('/users', [UserController::class, 'index'])
        ->name('users.index');
    Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])
        ->name('users.update-role');

    /*
    |--------------------------------------------------------------------------
    | CRUD Aset
    |--------------------------------------------------------------------------
    */
    Route::post('/aset/{aset}/restore', [AsetController::class, 'restore'])
        ->name('aset.restore')
        ->withTrashed();
    Route::delete('/aset/{aset}/force-delete', [AsetController::class, 'forceDelete'])
        ->name('aset.force-delete')
        ->withTrashed();
    Route::resource('aset', AsetController::class);

    /*
    |--------------------------------------------------------------------------
    | Show Aset By SKU
    |--------------------------------------------------------------------------
    */
    Route::get('/aset/sku/{sku}', [AsetController::class, 'showBySku'])
        ->name('aset.show.sku');

    /*
    |--------------------------------------------------------------------------
    | Riwayat Aset
    |--------------------------------------------------------------------------
    */
    Route::get('/riwayat-aset', [RiwayatAsetController::class, 'index'])
        ->name('riwayat.index');

    Route::delete('/riwayat-aset/{riwayatAset}', [RiwayatAsetController::class, 'destroy'])
        ->name('riwayat.destroy');

    /*
    |--------------------------------------------------------------------------
    | Print PDF
    |--------------------------------------------------------------------------
    */
    Route::get('/aset-print', [AsetController::class, 'printPdf'])
        ->name('aset.print');

    Route::get('/laporan/print-ringkasan', [AsetController::class, 'printRingkasan'])
        ->name('laporan.print.ringkasan');

    /*
    |--------------------------------------------------------------------------
    | Export Excel Laporan
    |--------------------------------------------------------------------------
    */
    Route::get('/laporan/export-excel', [AsetController::class, 'exportExcel'])
        ->name('laporan.export.excel');

    /*
    |--------------------------------------------------------------------------
    | Laporan
    |--------------------------------------------------------------------------
    */
    Route::get('/laporan', function () {

        $asets = Aset::orderBy('id', 'asc')->get();

        $totalAset = $asets->count();

        $totalNilai = $asets->sum(function ($item) {
            return $item->harga * ($item->jumlah ?? 1);
        });

        $kondisi = [
            'Baik' => $asets->where('kondisi', 'Baik')->count(),
            'Rusak' => $asets->where('kondisi', 'Rusak')->count(),
            'Perbaikan' => $asets->where('kondisi', 'Perbaikan')->count(),
        ];

        return view('laporan.index', compact(
            'asets',
            'totalAset',
            'totalNilai',
            'kondisi'
        ));

    })->name('laporan');

    /*
    |--------------------------------------------------------------------------
    | Peta Aset
    |--------------------------------------------------------------------------
    */
    Route::get('/peta-aset', function () {
        return view('peta.index');
    })->name('peta.aset');

    /*
    |--------------------------------------------------------------------------
    | Map Data
    |--------------------------------------------------------------------------
    */
    Route::get('/map-data', function () {

        return Aset::selectRaw('
                latitude,
                longitude,
                COUNT(*) as jumlah_aset,
                SUM(harga) as total_nilai
            ')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->groupBy('latitude', 'longitude')
            ->get();

    })->name('map.data');

    /*
    |--------------------------------------------------------------------------
    | Heatmap Data
    |--------------------------------------------------------------------------
    */
    Route::get('/heatmap-data', function () {

        return Aset::whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get(['latitude', 'longitude']);

    })->name('heatmap.data');

    /*
    |--------------------------------------------------------------------------
    | Import Aset CSV
    |--------------------------------------------------------------------------
    */
    Route::post('/import-aset', function (Request $request) {
        if (!in_array(Auth::user()->role, ['admin', 'staff'])) {
            abort(403);
        }

        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        Excel::import(new AsetImport, $request->file('file'));

        return redirect()->back()
            ->with('success', 'Data Aset berhasil diimpor!');

    })->name('aset.import');

    /*
    |--------------------------------------------------------------------------
    | Download Template CSV Aset
    |--------------------------------------------------------------------------
    */
    Route::get('/template-aset-csv', function () {
        if (!in_array(Auth::user()->role, ['admin', 'staff'])) {
            abort(403);
        }

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="template_import_aset.csv"',
        ];

        $columns = [
            'nama_barang', 'kode_barang', 'kode_sku', 'nup',
            'merk_tipe', 'jumlah', 'harga', 'spesifikasi',
            'cara_perolehan', 'tanggal_perolehan', 'jenis_barang',
            'kondisi', 'gedung', 'lantai', 'ruangan', 'pj_ruangan',
        ];

        $contoh = [
            'Laptop Asus ROG', 'AST-001', 'SKU-LA-001', '1',
            'Asus ROG', '1', '15000000', 'Core i7 Gen 12',
            'Pembelian', '01/01/2024', 'Laptop',
            'Baik', 'Gedung A10', 'Lantai 1', 'Lab Komputasi', 'Pak Budi',
        ];

        $callback = function () use ($columns, $contoh) {
            $handle = fopen('php://output', 'w');
            // BOM untuk Excel agar terbaca UTF-8
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($handle, $columns, ';');
            fputcsv($handle, $contoh, ';');
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    })->name('aset.template');

    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

require __DIR__.'/auth.php';