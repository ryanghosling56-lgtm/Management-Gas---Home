<?php

use App\Http\Controllers\ProdukController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;



Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login']);
Route::post('/register', [\App\Http\Controllers\AuthController::class, 'register']);


Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout']);
    Route::get('/profile', [\App\Http\Controllers\AuthController::class, 'profile']);

    Route::get('/dashboard/ringkasan', [\App\Http\Controllers\DashboardController::class, 'ringkasan']);

    // Admin dan Kasir
    Route::get('produk', [ProdukController::class, 'index']);
    Route::get('produk/{produk}', [ProdukController::class, 'show']);

    Route::apiResource('pelanggan', \App\Http\Controllers\PelangganController::class);
    Route::apiResource('transaksi', \App\Http\Controllers\TransaksiController::class)->only(['index', 'show', 'store', 'destroy']);

    Route::get('stok_log', [\App\Http\Controllers\Stok_logController::class, 'index']);

    //Hanya Admin
    Route::middleware('role:admin')->group(function () {
        Route::apiResource('produk', ProdukController::class)
            ->except(['index', 'show']);
        Route::get('stok_log/{stokLog}', [\App\Http\Controllers\Stok_logController::class, 'show']);
    });
});
