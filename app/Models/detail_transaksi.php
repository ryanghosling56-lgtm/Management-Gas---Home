<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class detail_transaksi extends Model
{
    protected $table = 'detail_transaksis';
    protected $primaryKey = 'id';

    protected $fillable = [
        'transaksi_id',
        'produk_id',
        'jumlah',
        'harga_saat_transaksi'
    ];


    # Relasi dengan model produk ; satu detail_transaksi terkait dengan satu produk
    public function produk()
    {
        return $this->belongsTo(produk::class);
    }

    # Relasi dengan model transaksi
    public function transaksi()
    {
        return $this->belongsTo(transaksi::class);
    }

}
