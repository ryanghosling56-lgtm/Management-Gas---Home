<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pelanggan extends Model
{
    protected $table = 'pelanggans';
    protected $primaryKey = 'id';

    protected $fillable = [
        'nama',
        'nik',
        'no_telepon',
        'alamat',
    ];

    # Relasi dengan model transaksi ; satu pelanggan bisa memiliki banyak transaksi
    public function transaksi()
    {
        return $this->hasMany(transaksi::class);
    }
}
