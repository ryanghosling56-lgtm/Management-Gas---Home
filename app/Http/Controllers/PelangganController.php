<?php

namespace App\Http\Controllers;

use App\Models\detail_transaksi;
use App\Models\pelanggan;
use App\Models\produk;
use App\Models\transaksi;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class PelangganController extends Controller
{

    use ApiResponse;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return $this->successResponse(pelanggan::latest()->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'nik' => 'nullable|string|max:255|unique:pelanggans,nik',
            'no_telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:500',
        ]);

        return $this->successResponse(pelanggan::create($data), 'Pelanggan created successfully', 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(pelanggan $pelanggan)
    {
        return $this->successResponse($pelanggan->load('transaksi.detail_transaksi.produk'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, pelanggan $pelanggan)
    {
        $data = $request->validate([
            'nama' => 'sometimes|string|max:255',
            'nik' => 'nullable|string|max:255|unique:pelanggans,nik,' . $pelanggan->id,
            'no_telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:500',
        ]);

        $pelanggan->update($data);

        return $this->successResponse($pelanggan, 'Pelanggan updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(pelanggan $pelanggan)
    {
        $pelanggan->delete();
        return $this->successResponse(null, 'Pelanggan deleted successfully');
    }
}
