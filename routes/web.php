<?php

use App\Http\Controllers\Pegawai\LaporanController as PegawaiLaporanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// ===== ADMIN (Dini) =====
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('kategori', \App\Http\Controllers\Admin\KategoriController::class)->except('show');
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
