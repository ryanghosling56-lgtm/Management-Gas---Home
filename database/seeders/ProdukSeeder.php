<?php

namespace Database\Seeders;

use App\Models\produk;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $produk = [
            [
                'nama_produk' => 'Gas LPG 3kg',
                'deskripsi' => 'Gas LPG 3kg untuk kebutuhan rumah tangga',
                'stok' => 100,
                'harga' => 19000,
            ],
            [
                'nama_produk' => 'Gas LPG 12kg',
                'deskripsi' => 'Gas LPG 12kg untuk kebutuhan usaha kecil',
                'stok' => 5,
                'harga' => 250000,
            ],

        ];

        foreach ($produk as $produkData) {
            \App\Models\Produk::updateOrCreate(
                ['nama_produk' => $produkData['nama_produk']],
                $produkData
            );
        }
        $this->command->info('Default products created successfully.'.count($produk).' produk dibuat.');
    }
}
