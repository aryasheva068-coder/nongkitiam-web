<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; // Pastikan ini ada
use Illuminate\Support\Collection; // Tambahan untuk fallback

class FrontendController extends Controller
{
    // 1. Halaman Utama
    public function index()
    {
        try {
            // Coba ambil data dari database
            $products = Product::all(); 
        } catch (\Exception $e) {
            // JIKA TABEL BELUM ADA DI WASMER, TAMPILKAN DATA DUMMY
            // Agar website tetap bisa diakses dan tidak error 500
            $products = collect([
                (object) ['id' => 1, 'nama_produk' => 'Mie Spesial Nongkitiam', 'kategori' => 'Makanan', 'harga' => 52000, 'deskripsi' => 'Mie ayam chasiu dengan bakso ikan.', 'gambar' => 'mie-spesial-nongkitiam.jpeg'],
                (object) ['id' => 2, 'nama_produk' => 'Misoa Nongkitiam', 'kategori' => 'Makanan', 'harga' => 41000, 'deskripsi' => 'Misoa, ayam diced, kuah kaldu.', 'gambar' => 'misoa.jpeg'],
                (object) ['id' => 3, 'nama_produk' => 'Osmanthus Lemonade', 'kategori' => 'Minuman', 'harga' => 24000, 'deskripsi' => 'Floral, citrusy, seger banget!', 'gambar' => 'osmantus-lemonet.jpeg'],
                (object) ['id' => 4, 'nama_produk' => 'Es Bongko', 'kategori' => 'Dessert', 'harga' => 25000, 'deskripsi' => 'Dessert tradisional dengan jelly kelapa lembut.', 'gambar' => 'es-bongko.jpeg'],
            ]);
        }

        $cart_count = count((array) session()->get('cart', []));
        return view('frontend.home', compact('products', 'cart_count'));
    }

    // 2. Halaman Checkout
    public function checkout($id)
    {
        try {
            $product = Product::findOrFail($id);
        } catch (\Exception $e) {
            // Fallback dummy jika tabel belum ada
            $product = (object) ['id' => $id, 'nama_produk' => 'Menu Dummy', 'kategori' => 'Makanan', 'harga' => 25000, 'deskripsi' => 'Deskripsi dummy', 'gambar' => 'default.jpg'];
        }
        
        $cart_count = count((array) session()->get('cart', []));
        return view('frontend.checkout', compact('product', 'cart_count'));
    }

    // 3. Tambah ke Keranjang
    public function addToCart($id)
    {
        try {
            $product = Product::findOrFail($id);
            $cart = session()->get('cart', []);

            if(isset($cart[$id])) {
                $cart[$id]['quantity']++;
            } else {
                $cart[$id] = [
                    "nama_produk" => $product->nama_produk,
                    "quantity" => 1,
                    "harga" => $product->harga,
                    "gambar" => $product->gambar,
                    "kategori" => $product->kategori
                ];
            }

            session()->put('cart', $cart);
            return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menambahkan ke keranjang (Database belum siap).');
        }
    }

    // 4. Lihat Keranjang
    public function viewCart()
    {
        $cart = session()->get('cart', []);
        $cart_count = count($cart);
        return view('frontend.cart', compact('cart', 'cart_count'));
    }

    // 5. Hapus dari Keranjang
    public function removeFromCart($id)
    {
        $cart = session()->get('cart', []);
        if(isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return redirect()->back()->with('success', 'Produk berhasil dihapus dari keranjang!');
    }
}