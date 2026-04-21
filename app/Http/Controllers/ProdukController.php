<?php

namespace App\Http\Controllers;

use App\Models\produk;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    use ApiResponse;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return $this->successResponse(produk::latest()->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle file upload jika gambar diunggah
        if ($request->hasFile('gambar')) {
            $imagePath = $request->file('gambar')->store('produk_images', 'public');
            $data['gambar'] = $imagePath;
        }

        return $this->successResponse(produk::create($data), 'Produk created successfully', 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(produk $produk)
    {
        return $this->successResponse($produk->load('stokLogs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, produk $produk)
    {
        $data = $request->validate([
            'nama_produk' => 'sometimes|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'sometimes|numeric|min:0',
            'stok' => 'sometimes|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);


        if ($request->hasFile('gambar')) {

            if ($produk->gambar) {
                Storage::disk('public')->delete($produk->gambar);
            }
            $imagePath = $request->file('gambar')->store('produk', 'public');
            $data['gambar'] = $imagePath;
        }

        $produk->update($data);
        return $this->successResponse($produk, 'Produk updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(produk $produk)
    {
        if ($produk->gambar) {
            Storage::disk('public')->delete($produk->gambar);
        }

        $produk->delete();
        return $this->successResponse(null, 'Produk deleted successfully');
    }
}
