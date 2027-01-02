<?php

use App\Http\Controllers\Admin\WargaController;
use App\Http\Controllers\Pegawai\LaporanController as PegawaiLaporanController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\Warga\LaporanController as WargaLaporanController;
use Illuminate\Support\Facades\Route;

Route::get('/', [\App\Http\Controllers\Auth\LoginController::class, 'beranda'])->name('home');

// ===== LOGIN (Eko) =====
Route::middleware('guest')->group(function () {
    Route::get('login', [\App\Http\Controllers\Auth\LoginController::class, 'create'])->name('login');
    Route::post('login', [\App\Http\Controllers\Auth\LoginController::class, 'store'])->middleware('throttle:10,1');
});
Route::post('logout', [\App\Http\Controllers\Auth\LoginController::class, 'destroy'])->middleware('auth')->name('logout');

// ===== WARGA (Eko) =====
Route::middleware(['auth', 'role:warga'])->prefix('warga')->name('warga.')->group(function () {
    Route::resource('laporan', WargaLaporanController::class);
    Route::post('laporan/{laporan}/rating', [WargaLaporanController::class, 'beriRating'])->name('laporan.rating');
});

// ===== PEGAWAI (Ryan) =====
Route::middleware(['auth', 'role:pegawai'])->prefix('pegawai')->name('pegawai.')->group(function () {
    // Dashboard dan Laporan
    Route::get('dashboard', [\App\Http\Controllers\Pegawai\DashboardController::class, 'index'])->name('dashboard');
    Route::get('laporan', [PegawaiLaporanController::class, 'index'])->name('laporan.index');
    Route::get('laporan/{laporan}', [PegawaiLaporanController::class, 'show'])->name('laporan.show');
    Route::patch('laporan/{laporan}/status', [PegawaiLaporanController::class, 'updateStatus'])->name('laporan.status');
    Route::post('laporan/{laporan}/tanggapan', [PegawaiLaporanController::class, 'storeTanggapan'])->name('laporan.tanggapan');
});

// ===== REGISTRASI (Zany) =====
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])
    ->name('register');

Route::post('/register', [RegisterController::class, 'register'])
    ->name('register.store');

// ===== ADMIN (Dini) =====
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('kategori', \App\Http\Controllers\Admin\KategoriController::class)->except('show');
    Route::resource('rt', \App\Http\Controllers\Admin\RtController::class)->except('show');
    Route::resource('pegawai', \App\Http\Controllers\Admin\PegawaiController::class)->except('show');
    Route::get('warga', [WargaController::class, 'index'])->name('warga.index');
    Route::delete('warga/{warga}', [WargaController::class, 'destroy'])->name('warga.destroy');
});

// ===== UNDUH FOTO (Dini) =====
Route::get('laporan/{laporan}/foto', [\App\Http\Controllers\FotoLaporanController::class, 'unduh'])
    ->middleware('auth')
    ->name('laporan.foto');
