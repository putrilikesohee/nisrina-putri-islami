<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Halaman Katalog Utama
Route::get('/', [ProductController::class, 'index'])->name('product.index');

// Halaman Detail Produk
Route::get('/product/{product}', [ProductController::class, 'show'])->name('product.detail');

// Halaman Kontak
Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// Otomatisasi Route Login/Register dari Laravel UI
Auth::routes();

// Proteksi Fitur Admin - Hanya bisa diakses jika sudah login
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/create', [ProductController::class, 'create'])->name('product.create');
    Route::post('/admin/store', [ProductController::class, 'store'])->name('product.store');
});