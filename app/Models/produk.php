<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class produk extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nama_produk',
        'harga',
        'stok',
        'deskripsi',
        'gambar',
    ];

    # Relasi dengan model detail_transaksi ; satu produk bisa muncul di banyak detail_transaksi
    public function stokLogs()
    {
        return $this->hasMany(stok_log::class);
    }
}
