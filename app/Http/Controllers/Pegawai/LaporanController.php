<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\RiwayatStatus;
use App\Models\Tanggapan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    // Daftar semua laporan warga
    public function index()
    {
        $laporans = Laporan::with(['user', 'kategori', 'rt'])->latest()->get();

        return view('pegawai.laporan.index', compact('laporans'));
    }

    // Detail satu laporan
    public function show(Laporan $laporan)
    {
        $laporan->load(['user', 'kategori', 'rt', 'tanggapans.user', 'riwayatStatuses.user']);

        return view('pegawai.laporan.show', compact('laporan'));
    }

    // Ubah status dan catat riwayatnya
    public function updateStatus(Request $request, Laporan $laporan)
    {
        $request->validate([
            'status' => 'required|in:dilaporkan,diproses,selesai',
        ]);

        $lama = $laporan->status;
        $baru = $request->status;

        if ($lama !== $baru) {
            // Status dan riwayat harus tersimpan bersamaan
            DB::transaction(function () use ($laporan, $lama, $baru) {
                $laporan->update(['status' => $baru]);

                RiwayatStatus::create([
                    'laporan_id' => $laporan->id,
                    'user_id' => auth()->id(),
                    'status_lama' => $lama,
                    'status_baru' => $baru,
                ]);
            });
        }

        return back()->with('success', 'Status laporan diperbarui.');
    }

    // Simpan tanggapan pegawai
    public function storeTanggapan(Request $request, Laporan $laporan)
    {
        $data = $request->validate([
            'isi' => 'required|string',
        ]);

        Tanggapan::create([
            'laporan_id' => $laporan->id,
            'user_id' => auth()->id(),
            'isi' => $data['isi'],
        ]);

        return back()->with('success', 'Tanggapan terkirim.');
    }
}
