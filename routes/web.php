<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController; // Wajib diimport biar gak error target class tidak ditemukan

// 1. HALAMAN UTAMA (Katalog M.A Outdoor ala Foresta Adventure)
Route::get('/', [ProductController::class, 'index'])->name('home');

// 2. FITUR KERANJANG BELANJA SAKTI (Sudah Bersatu dan Komplit!)
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::get('/add-to-cart/{id}', [CartController::class, 'add'])->name('add.to.cart');
Route::get('/remove-from-cart/{id}', [CartController::class, 'remove'])->name('remove.from.cart');

// 3. HALAMAN PANEL ADMIN DASHBOARD (CRUD)
Route::get('/admin', [ProductController::class, 'adminDashboard'])->name('admin.dashboard');

// Jalur Pengelolaan Manajemen Barang (CRUD Admin)
Route::get('/product/create', [ProductController::class, 'create']);
Route::post('/product/store', [ProductController::class, 'store']);
Route::get('/product/edit/{id}', [ProductController::class, 'edit']);
Route::post('/product/update/{id}', [ProductController::class, 'update']);
Route::get('/product/delete/{id}', [ProductController::class, 'destroy']); 

// 4. HALAMAN PRODUK TAMBAHAN (Tetap diamankan biar bisa diakses)
Route::get('/products', function () {
    $products = \App\Models\Product::all(); 
    return view('products', compact('products'));
});