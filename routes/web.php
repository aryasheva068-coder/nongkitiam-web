<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\OrderController; // <-- TAMBAHKAN INI

// --- ROUTE FRONTEND ---
Route::get('/', [FrontendController::class, 'index'])->name('home');
Route::get('/checkout/{id}', [FrontendController::class, 'checkout'])->name('checkout');

// Route Keranjang (Cart)
Route::post('/cart/add/{id}', [FrontendController::class, 'addToCart'])->name('cart.add');
Route::get('/cart', [FrontendController::class, 'viewCart'])->name('cart.view');
Route::get('/cart/remove/{id}', [FrontendController::class, 'removeFromCart'])->name('cart.remove');

// --- ROUTE LOGIN & LOGOUT ---
Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// --- ROUTE ADMIN (Wajib Login) ---
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
    
    Route::get('/products/export/pdf', [ProductController::class, 'exportPDF'])->name('products.pdf');
    Route::resource('products', ProductController::class);
});

// --- ROUTE CS (Customer Service) ---
Route::prefix('cs')->middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('cs.dashboard');
    })->name('cs.dashboard');
});

// --- ROUTE ORDERS (Pemesanan) ---
Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');