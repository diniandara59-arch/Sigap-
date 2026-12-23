<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use App\Models\Laporan;

class DashboardController extends Controller
{
    public function index()
    {
        $laporans = Laporan::with(['kategori', 'rt'])->get();

        // Hitung jumlah laporan untuk tiap kelompok
        $perStatus = $laporans->groupBy('status')->map->count();
        $perKategori = $laporans->groupBy(fn ($l) => $l->kategori->nama ?? 'Lainnya')->map->count();
        $perRt = $laporans->groupBy(fn ($l) => ($l->rt->nama_rt ?? '-') . ' / ' . ($l->rt->nama_rw ?? '-'))->map->count();

        return view('pegawai.dashboard', [
            'total' => $laporans->count(),
            'perStatus' => $perStatus,
            'perKategori' => $perKategori,
            'perRt' => $perRt,
        ]);
    }
}
