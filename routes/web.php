<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// ===== ADMIN (Dini) =====
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('kategori', \App\Http\Controllers\Admin\KategoriController::class)->except('show');
});
