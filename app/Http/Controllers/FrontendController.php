<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; // Memanggil Model Product

class FrontendController extends Controller
{
    // 1. Menampilkan Halaman Utama (Daftar Menu)
    public function index()
    {
        // Ambil semua data produk dari database
        $products = Product::all(); 
        
        // Kirim data produk ke tampilan (view)
        // Pastikan kamu punya file di resources/views/frontend/home.blade.php
        return view('frontend.home', compact('products')); 
    }

    // 2. Menampilkan Halaman Checkout (Pemesanan)
    public function checkout($id)
    {
        // Ambil 1 data produk berdasarkan ID yang diklik
        $product = Product::findOrFail($id);
        
        // Arahkan ke halaman form checkout
        // Pastikan kamu punya file di resources/views/frontend/checkout.blade.php
        return view('frontend.checkout', compact('product'));
    }
}