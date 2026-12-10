<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function create()
    {
        // Pastikan kamu punya view form pemesanan di sini
        return view('orders.create'); 
    }

    public function store(Request $request)
    {
        // Validasi input termasuk keterangan
        $request->validate([
            'nama_pemesan' => 'required|string',
            'no_hp' => 'required|string',
            'alamat' => 'required|string',
            'keterangan' => 'nullable|string', // <-- Input Keterangan
        ]);

        Order::create([
            'nama_pemesan' => $request->nama_pemesan,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'keterangan' => $request->keterangan,
            'status' => 'Pending'
        ]);

        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil dibuat!');
    }

    public function index()
    {
        $orders = Order::latest()->get();
        return view('orders.index', compact('orders'));
    }
}