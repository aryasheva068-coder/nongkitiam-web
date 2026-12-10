<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; // Pastikan ini ada

class FrontendController extends Controller
{
    // 1. Halaman Utama
    public function index()
    {
        $products = Product::all();
        $cart_count = count((array) session()->get('cart', []));
        return view('frontend.home', compact('products', 'cart_count'));
    }

    // 2. Halaman Checkout
    public function checkout($id)
    {
        $product = Product::findOrFail($id);
        $cart_count = count((array) session()->get('cart', []));
        return view('frontend.checkout', compact('product', 'cart_count'));
    }

    // 3. Tambah ke Keranjang
    public function addToCart($id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);

        // Jika produk sudah ada di keranjang, tambah quantity
        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            // Jika belum, buat data baru di keranjang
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