<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class transaksi extends Model
{
    protected $table = 'transaksi';
    protected $primaryKey = 'id';

    protected $fillable = [
        'pelanggan_id',
        'user_id',
        'total_harga',
        'jumlah_bayar',
        'kembalian',
    ];

    # Relasi dengan model User ; satu transaksi terkait dengan satu user
    public function users()
    {
        return $this->belongsTo(User::class);
    }

    # Relasi dengan model pelanggan ; satu transaksi terkait dengan satu pelanggan
    public function pelanggan()
    {
        return $this->belongsTo(pelanggan::class);
    }

    # Relasi dengan model detail_transaksi ; satu transaksi bisa memiliki banyak detail_transaksi
    public function detailTransaksi()
    {
        return $this->hasMany(detail_transaksi::class);
    }
}
