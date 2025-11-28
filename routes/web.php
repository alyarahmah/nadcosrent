<?php

use App\Http\Controllers\CostumeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route ini secara otomatis akan membuat semua URL yang diperlukan untuk CRUD (Create, Read, Update, Delete)
// GET /costumes -> index()
// GET /costumes/{costume} -> show()
// dan lainnya...
Route::resource('costumes', CostumeController::class);