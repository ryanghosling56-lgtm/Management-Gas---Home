<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class stok_log extends Model
{
    protected $table = 'stok_logs';
    protected $primaryKey = 'id';

    protected $fillable = [
        'produk_id',
        'tipe',
        'jumlah',
        'keterangan',
    ];

    # Relasi dengan model produk ; satu stok_log terkait dengan satu produk
    public function produk()
    {
        return $this->belongsTo(produk::class);
    }
}
