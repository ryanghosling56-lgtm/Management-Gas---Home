<?php

namespace App\Http\Controllers;

use App\Models\produk;
use App\Traits\ApiResponse;


class DashboardController extends Controller
{
    use ApiResponse;
    /**
     * Display a listing of the resource.
     */

     // Menampilkan ringkasan data untuk dashboard
    public function ringkasan()
    {
        return $this->successResponse([
            'stok_produk' => produk::all(['id', 'nama_produk', 'stok', 'harga']),

            'penjualan_hari_ini' => [
                'total_transaksi' => \App\Models\transaksi::whereDate('created_at', today())->count(),
                'total_pendapatan' => \App\Models\transaksi::whereDate('created_at', today())->sum('total_harga'),
            ],

            'penjualan_bulan_ini' => [
                'total_transaksi' => \App\Models\transaksi::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count(),
                'total_pendapatan' => \App\Models\transaksi::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->sum('total_harga'),
            ],
        ]);
    }

}
