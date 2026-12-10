<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'nama_produk' => 'Bakmi Spesial Nongkitiam',
                'kategori' => 'Makanan',
                'harga' => 25000,
                'deskripsi' => 'Bakmi dengan topping ayam, bakso, dan pangsit goreng.',
                'gambar' => 'bakmi.jpg',
            ],
            [
                'nama_produk' => 'Bakmi Ayam Jamur',
                'kategori' => 'Makanan',
                'harga' => 22000,
                'deskripsi' => 'Bakmi dengan potongan ayam kecap dan jamur.',
                'gambar' => 'bakmi-ayam.jpg',
            ],
            [
                'nama_produk' => 'Roti Bakar Keju',
                'kategori' => 'Dessert',
                'harga' => 15000,
                'deskripsi' => 'Roti bakar dengan isian keju mozarella melimpah.',
                'gambar' => 'roti-keju.jpg',
            ],
            [
                'nama_produk' => 'Kopi Susu Gula Aren',
                'kategori' => 'Minuman',
                'harga' => 18000,
                'deskripsi' => 'Kopi susu kekinian dengan gula aren asli.',
                'gambar' => 'kopi-aren.jpg',
            ],
            [
                'nama_produk' => 'Es Teh Manis',
                'kategori' => 'Minuman',
                'harga' => 5000,
                'deskripsi' => 'Teh manis segar dengan es batu.',
                'gambar' => 'es-teh.jpg',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}