<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CostumeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
// Route ini secara otomatis akan membuat semua URL yang diperlukan untuk CRUD (Create, Read, Update, Delete)
// GET /costumes -> index()
// GET /costumes/{costume} -> show()
// dan lainnya...
Route::resource('costumes', CostumeController::class)->only([
    'index', 'show'
]);

// Grup ini sekarang memerlukan pengguna untuk login DAN menjadi admin
Route::middleware(['auth', 'admin'])->group(function () {
    // Route untuk dashboard admin
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Melindungi rute untuk membuat, menyimpan, mengedit, update, dan hapus kostum
    Route::resource('costumes', CostumeController::class)->except([
        'index', 'show'
    ]);
});

require __DIR__.'/auth.php';
