<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\AsetApiController;

Route::get('/test', function () {
    return response()->json([
        'message' => 'API aktif'
    ]);
});

Route::post('/login', [AuthApiController::class, 'login']);

Route::get('/login-test', function () {
    return response()->json([
        'message' => 'API Login Route Aktif'
    ]);
});

// Detail aset berdasarkan SKU
Route::get('/aset/sku/{sku}', [AsetApiController::class, 'showBySku']);

// Detail aset berdasarkan ID
Route::get('/aset/id/{id}', [AsetApiController::class, 'showById']);

// Update kondisi saja
Route::put('/aset/{id}/kondisi', [AsetApiController::class, 'updateKondisi']);

// Update data aset dari mobile
Route::put('/aset/{id}/mobile-update', [AsetApiController::class, 'mobileUpdate']);

// Ambil aset terdekat berdasarkan latitude longitude
Route::get('/aset/terdekat', [AsetApiController::class, 'nearby']);

Route::get('/lokasi-options', [AsetApiController::class, 'lokasiOptions']);

Route::get('/kecamatan-options', [AsetApiController::class, 'kecamatanOptions']);
Route::get('/desa-by-kecamatan', [AsetApiController::class, 'desaByKecamatan']);