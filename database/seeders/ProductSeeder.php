<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // --- MAKANAN & BAKMI ---
            [
                'nama_produk' => 'Mie Spesial Nongkitiam',
                'kategori' => 'Makanan',
                'harga' => 52000,
                'deskripsi' => 'Mie ayam chasiu dengan tambahan bakso ikan dan pangsit rebus.',
                'gambar' => 'mie-spesial-nongkitiam.jpeg', 
            ],
            [
                'nama_produk' => 'Misoa Nongkitiam',
                'kategori' => 'Makanan',
                'harga' => 41000,
                'deskripsi' => 'Misoa, ayam diced, kuah kaldu.',
                'gambar' => 'misoa.jpeg',
            ],
            [
                'nama_produk' => 'Nasi Goreng Yang Chow',
                'kategori' => 'Makanan',
                'harga' => 38000,
                'deskripsi' => 'Nasi goreng khas Yang Chow dengan kerupuk dan acar.',
                'gambar' => 'nasi-goreng-yang-cau.jpeg',
            ],
            [
                'nama_produk' => 'Nasi Hainam Nongkitiam',
                'kategori' => 'Makanan',
                'harga' => 52000,
                'deskripsi' => 'Nasi Hainam Ayam Rebus dengan tambahan hekeng dan pangsit rebus.',
                'gambar' => 'nasihainamnongkitiam.jpeg',
            ],
            [
                'nama_produk' => 'Lumpia Kulit Tahu',
                'kategori' => 'Makanan',
                'harga' => 18000,
                'deskripsi' => 'Dimsum isi ayam juicy dibalut kulit lumpia yang gurih.',
                'gambar' => 'lumpia-kulit-tahu.jpeg',
            ],

            // --- DESSERT ---
            [
                'nama_produk' => 'Es Bongko',
                'kategori' => 'Dessert',
                'harga' => 25000,
                'deskripsi' => 'Dessert tradisional dengan jelly kelapa lembut, disajikan dingin dan menyegarkan.',
                'gambar' => 'es-bongko.jpeg',
            ],
            [
                'nama_produk' => 'Che Hun Tiau',
                'kategori' => 'Dessert',
                'harga' => 25000,
                'deskripsi' => 'Kombinasi ketan hitam, kacang merah, bongko, dan che hun tiau dalam semangkuk dessert.',
                'gambar' => 'chehuntiaw.jpeg',
            ],
            [
                'nama_produk' => 'Kolak Ubi Ungu',
                'kategori' => 'Dessert',
                'harga' => 25000,
                'deskripsi' => 'Manis legit dengan isian ubi ungu, pisang & kolang-kaling.',
                'gambar' => 'kolak-ubi.jpeg',
            ],

            // --- MINUMAN ---
            [
                'nama_produk' => 'Osmanthus Lemonade',
                'kategori' => 'Minuman',
                'harga' => 24000,
                'deskripsi' => 'Floral, citrusy, seger banget!',
                'gambar' => 'osmantus-lemonet.jpeg',
            ],
            [
                'nama_produk' => 'Roasted Oolong Milk Tea',
                'kategori' => 'Minuman',
                'harga' => 25000,
                'deskripsi' => 'Creamy, roasted, tea-nya tetap kerasa. (Iced)',
                'gambar' => 'roasted-olong-milk-tea.jpeg',
            ],
            [
                'nama_produk' => 'Ube Cloud Milk Tea',
                'kategori' => 'Minuman',
                'harga' => 32000,
                'deskripsi' => 'Ube creamy dengan cloud foam yang light & fluffy.',
                'gambar' => 'ube-cloude.jpeg',
            ],
            [
                'nama_produk' => 'Yun Yueng',
                'kategori' => 'Minuman',
                'harga' => 22000,
                'deskripsi' => 'Creamy, malty, dengan light kick dari kopi & teh. (Iced)',
                'gambar' => 'yun-yeng.jpeg',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}