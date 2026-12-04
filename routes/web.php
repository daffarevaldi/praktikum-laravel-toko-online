<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Halaman utama langsung diarahkan ke daftar produk (atau tetap welcome)
Route::get('/', [ProductController::class, 'index'])->name('home');

// Halaman publik: lihat daftar produk & detail produk
Route::get('/products', [ProductController::class, 'index'])->name('products.index');

// Halaman admin (CRUD tambah, edit, hapus): wajib login (middleware auth)
Route::middleware('auth')->group(function () {
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
});

// Route show taruh paling bawah agar /products/create tidak dianggap {product}
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

// Bawaan Breeze
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';