<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

// Halaman Utama Katalog Produk
Route::get('/', [ProductController::class, 'indexHome'])->name('home');

// Kelompok Rute Guest (Belum login)
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Kelompok Rute Auth (Sudah login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Fitur Keranjang Belanja & Checkout (Pembeli)
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::get('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');

    // Riwayat Pesanan (Pembeli)
    Route::get('/orders/my', [OrderController::class, 'indexHome'])->name('orders.index');
    Route::get('/orders/success', [OrderController::class, 'success'])->name('orders.success');

    // Panel Admin & CRUD Produk
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
    Route::resource('/admin/products', ProductController::class);

    // Manajemen Pesanan Toko (Admin)
    Route::get('/admin/orders', [OrderController::class, 'index'])->name('admin.orders.index');
    Route::put('/admin/orders/{id}/update', [OrderController::class, 'updateStatus'])->name('admin.orders.update');
});