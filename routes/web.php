<?php

use App\Http\Controllers\Admin\PenjualanController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ===== HALAMAN PENGUNJUNG (terbuka untuk umum) ===== //
Route::get('/', [KatalogController::class, 'index'])->name('katalog');

// ===== PENGARAH SETELAH LOGIN / REGISTER ===== //
// Admin dikirim ke Data Produk, user biasa dikirim ke katalog.
Route::get('/dashboard', function () {
    if (Auth::user()->role == 'admin') {
        return redirect()->route('admin.produk.index');
    }
    return redirect()->route('katalog');
})->middleware('auth')->name('dashboard');

// ===== PROFIL (semua yang sudah login) ===== //
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// ===== KERANJANG DAN CHECKOUT (wajib login) ===== //
Route::middleware('auth')->group(function () {
    Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
    Route::post('/keranjang/{produk}', [KeranjangController::class, 'tambah'])->name('keranjang.tambah');
    Route::delete('/keranjang/{id}', [KeranjangController::class, 'hapus'])->name('keranjang.hapus');
    Route::post('/checkout', [KeranjangController::class, 'checkout'])->name('checkout');
});

// ===== HALAMAN ADMIN (wajib login DAN role admin) ===== //
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('produk', ProdukController::class)->except('show');
    Route::get('/penjualan', [PenjualanController::class, 'index'])->name('penjualan');
});

// ===== Route login, register,logout (dari Breeze) ===== 
require __DIR__.'/auth.php';