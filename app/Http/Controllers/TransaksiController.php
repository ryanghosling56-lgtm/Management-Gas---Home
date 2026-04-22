<?php

namespace App\Http\Controllers;

use App\Models\detail_transaksi;
use App\Models\produk;
use App\Models\stok_log;
use App\Models\transaksi;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    use ApiResponse;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $transaksi = transaksi::with('pelanggan', 'user', 'detail_transaksi.produk')->latest()->get();
        return $this->successResponse($transaksi);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'pelanggan_id' => 'nullable|exists:pelanggans,id',
            'jumlah_bayar' => 'required|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.produk_id' => 'required|exists:produks,id',
            'items.*.jumlah' => 'required|integer|min:1',
        ]);

        $transaksi = DB::transaction(function () use ($request) {

        $total_harga = 0;
        $itemsData = [];

        // Hitung total harga dan siapkan data untuk detail transaksi
        foreach ($request->items as $item) {
            $produk = produk::lockForUpdate()->findOrFail($item['produk_id']);

            if ($produk->stok < $item['jumlah']) {
                throw new \Exception(
                    "Stok produk {$produk->nama} tidak cukup. Stok tersedia: {$produk->stok}"
                );
            }

            $subtotal = $produk->harga * $item['jumlah'];
            $total_harga += $subtotal;

            $itemsData[] = [
                'produk' => $produk,
                'jumlah' => $item['jumlah'],
                'harga_saat_transaksi' => $produk->harga,
                'subtotal' => $subtotal,
            ];
        }

        // Validasi uang bayar
        if ($request->jumlah_bayar < $total_harga) {
            throw new \Exception(
                "Jumlah bayar kurang. Total: {$total_harga}, Dibayar: {$request->jumlah_bayar}"
            );
        }

        // Hitung kembalian
        $kembalian = $request->jumlah_bayar - $total_harga;

        // Simpan transaksi
        $transaksi = transaksi::create([
            'pelanggan_id' => $request->pelanggan_id,
            'user_id' => Auth::id(),
            'total_harga' => $total_harga,
            'jumlah_bayar' => $request->jumlah_bayar,
            'kembalian' => $kembalian,
        ]);

        //Buat detail transaksi dan update stok per item
        foreach ($itemsData as $item) {
            detail_transaksi::create([
                'transaksi_id' => $transaksi->id,
                'produk_id' => $item['produk']->id,
                'jumlah' => $item['jumlah'],
                'harga_saat_transaksi' => $item['harga_saat_transaksi'],
            ]);

            //kurangi stok produk
            $item['produk']->decrement('stok', $item['jumlah']);

            //Catat log stok keluar
            stok_log::create([
                'produk_id' => $item['produk']->id,
                'tipe' => 'keluar',
                'jumlah' => $item['jumlah'],
                'keterangan' => "Transaksi ID: {$transaksi->id}",
            ]);

        }
        return $transaksi->load(['pelanggan', 'user', 'detail_transaksi.produk']);
    });

    return $this->successResponse($transaksi, 'Transaksi berhasil disimpan', 201);
    }




    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $transaksi = transaksi::with('pelanggan', 'user', 'detail_transaksi.produk')->find($id);

        if (!$transaksi) {
            return $this->errorResponse('Transaksi tidak ditemukan', 404);
        }

        return $this->successResponse($transaksi);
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
    public function destroy(transaksi $transaksi)
    {
        DB::transaction(function () use ($transaksi) {
            // Kembalikan stok produk
            foreach ($transaksi->detail_transaksi()->get() as $detail) {
                $produk = produk::find($detail->produk_id);
                if ($produk) {
                    $produk->increment('stok', $detail->jumlah);

                    // Catat log stok masuk
                    stok_log::create([
                        'produk_id' => $produk->id,
                        'tipe' => 'masuk',
                        'jumlah' => $detail->jumlah,
                        'keterangan' => "Pengembalian stok dari pembatalan Transaksi ID: {$transaksi->id}",
                    ]);
                }

                $transaksi->detail_transaksi()->where('id', $detail->id)->delete();
                $transaksi->delete();
            };

            return $this->successResponse(null, 'Transaksi berhasil dibatalkan dan stok produk dikembalikan, stok produk telah diperbarui');



        });
    }
}
