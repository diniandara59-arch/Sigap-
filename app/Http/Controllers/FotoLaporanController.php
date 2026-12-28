<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Support\Facades\Storage;

class FotoLaporanController extends Controller
{
    public function unduh(Laporan $laporan)
    {
        $user = auth()->user();

        abort_unless($user->role !== 'warga' || $laporan->user_id === $user->id, 403);
        abort_if(! $laporan->foto || ! Storage::disk('public')->exists($laporan->foto), 404);

        return Storage::disk('public')->download($laporan->foto);
    }
}
