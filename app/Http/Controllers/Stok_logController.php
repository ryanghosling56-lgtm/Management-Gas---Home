<?php

namespace App\Http\Controllers;

use App\Models\stok_log;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class Stok_logController extends Controller
{
    use ApiResponse;
    /**
     * Display a listing of the resource.
     */

    // Menampilkan semua log stok dengan opsi filter berdasarkan produk_id dan tipe
    public function index(Request $request)
    {
        $logs = stok_log::with('produk')
        ->when($request->produk_id, fn($q) => $q->where('produk_id', $request->produk_id))
        ->when($request->tipe, fn($q) => $q->where('tipe', $request->tipe))
        ->latest()
        ->get();

        return $this->successResponse($logs);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */

    // Menampilkan detail log stok berdasarkan ID
    public function show(stok_log $stokLog)
    {
        return $this->successResponse($stokLog->load('produk'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
