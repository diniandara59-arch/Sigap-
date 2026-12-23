<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\Laporan;

class LaporanController extends Controller
{
    public function index()
    {
        $laporans = Laporan::with(['kategori', 'rt'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('warga.laporan.index', compact('laporans'));
    }
}
