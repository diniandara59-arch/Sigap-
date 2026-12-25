<?php

use App\Http\Controllers\Pegawai\LaporanController as PegawaiLaporanController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;

Route::get('/', [\App\Http\Controllers\Auth\LoginController::class, 'beranda'])->name('home');

// ===== LOGIN (Eko) =====
Route::middleware('guest')->group(function () {
    Route::get('login', [\App\Http\Controllers\Auth\LoginController::class, 'create'])->name('login');
    Route::post('login', [\App\Http\Controllers\Auth\LoginController::class, 'store'])->middleware('throttle:10,1');
});
Route::post('logout', [\App\Http\Controllers\Auth\LoginController::class, 'destroy'])->middleware('auth')->name('logout');

// ===== WARGA (Eko) =====
Route::middleware(['auth', 'role:warga'])->prefix('warga')->name('warga.')->group(function () {
    Route::resource('laporan', \App\Http\Controllers\Warga\LaporanController::class);
});

// ===== PEGAWAI (Ryan) =====
// Setelah auth ter-merge, ubah baris pertama menjadi:
// Route::middleware(['auth', 'role:pegawai'])->prefix('pegawai')->name('pegawai.')->group(function () {
Route::prefix('pegawai')->name('pegawai.')->group(function () {
    // Dashboard dan Laporan
    Route::get('dashboard', [\App\Http\Controllers\Pegawai\DashboardController::class, 'index'])->name('dashboard');
    Route::get('laporan', [PegawaiLaporanController::class, 'index'])->name('laporan.index');
    Route::get('laporan/{laporan}', [PegawaiLaporanController::class, 'show'])->name('laporan.show');
    Route::patch('laporan/{laporan}/status', [PegawaiLaporanController::class, 'updateStatus'])->name('laporan.status');
    Route::post('laporan/{laporan}/tanggapan', [PegawaiLaporanController::class, 'storeTanggapan'])->name('laporan.tanggapan');
});

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])
    ->name('register');

Route::post('/register', [RegisterController::class, 'register'])
    ->name('register.store');
// ===== ADMIN (Dini) =====
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('kategori', \App\Http\Controllers\Admin\KategoriController::class)->except('show');
    Route::resource('rt', \App\Http\Controllers\Admin\RtController::class)->except('show');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('kategori', \App\Http\Controllers\Admin\KategoriController::class)->except('show');
    Route::resource('rt', \App\Http\Controllers\Admin\RtController::class)->except('show');
    Route::resource('pegawai', \App\Http\Controllers\Admin\PegawaiController::class)->except('show');
});
