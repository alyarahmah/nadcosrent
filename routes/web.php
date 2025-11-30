<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\TransactionController as AdminTransactionController;
use App\Http\Controllers\Admin\CostumeController as AdminCostumeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CostumeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Grup untuk semua pengguna yang sudah login
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rute untuk pelanggan melihat katalog
    Route::resource('costumes', CostumeController::class)->only([
        'index', 'show'
    ]);
    // Tambahkan rute untuk pemesanan pelanggan di sini nanti
});

// Grup ini sekarang memerlukan pengguna untuk login DAN menjadi admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Route untuk dashboard admin
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Rute untuk mengelola Kostum, Kategori, dan Transaksi
    Route::resource('costumes', AdminCostumeController::class);
    Route::resource('categories', AdminCategoryController::class);
    Route::get('transactions', [AdminTransactionController::class, 'index'])->name('transactions.index');
    // Tambahkan rute lain untuk konfirmasi pembayaran, pengembalian, dll.
});

require __DIR__.'/auth.php';
