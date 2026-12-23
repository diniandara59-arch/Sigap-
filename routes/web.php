<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// ===== WARGA (Eko) =====
Route::prefix('warga')->name('warga.')->group(function () {
Route::resource('laporan',
\App\Http\Controllers\Warga\LaporanController::class);
});
