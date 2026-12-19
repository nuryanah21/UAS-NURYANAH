<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::insert([
            [
                'nama_produk' => 'Headphone',
                'deskripsi' => 'Headphone berkualitas',
                'harga' => 150000,
                'stok' => 20,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nama_produk' => 'Jam Tangan',
                'deskripsi' => 'Jam tangan elegan',
                'harga' => 200000,
                'stok' => 15,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nama_produk' => 'Tas',
                'deskripsi' => 'Tas sehari-hari',
                'harga' => 175000,
                'stok' => 10,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}