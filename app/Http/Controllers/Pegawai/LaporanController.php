<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\RiwayatStatus;
use App\Models\Tanggapan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{
    // Daftar laporan warga, bisa difilter
    public function index(Request $request)
    {
        $laporans = Laporan::with(['user', 'kategori', 'rt'])
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->when($request->kategori_id, fn ($q, $v) => $q->where('kategori_id', $v))
            ->when($request->dari, fn ($q, $v) => $q->whereDate('tanggal_lapor', '>=', $v))
            ->when($request->sampai, fn ($q, $v) => $q->whereDate('tanggal_lapor', '<=', $v))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $kategoris = Kategori::orderBy('nama')->get();

        return view('pegawai.laporan.index', compact('laporans', 'kategoris'));
    }

    // Detail satu laporan
    public function show(Laporan $laporan)
    {
        $laporan->load(['user', 'kategori', 'rt', 'tanggapans.user', 'riwayatStatuses.user']);

        return view('pegawai.laporan.show', compact('laporan'));
    }

    // Ubah status, upload foto after, dan catat riwayatnya
    public function updateStatus(Request $request, Laporan $laporan)
    {
        $request->validate([
            'status' => 'required|in:dilaporkan,diproses,selesai',
            'foto_after' => 'nullable|image|max:2048',
        ]);

        $lama = $laporan->status;
        $baru = $request->status;
        $dataUpdate = ['status' => $baru];

        if ($request->hasFile('foto_after')) {
            if ($laporan->foto_after) {
                Storage::disk('public')->delete($laporan->foto_after);
            }

            $dataUpdate['foto_after'] = $request->file('foto_after')->store('laporan_after', 'public');
        }

        if ($lama !== $baru || $request->hasFile('foto_after')) {
            // Status, foto after, dan riwayat tersimpan bersamaan
            DB::transaction(function () use ($laporan, $lama, $baru, $dataUpdate) {
                $laporan->update($dataUpdate);

                if ($lama !== $baru) {
                    RiwayatStatus::create([
                        'laporan_id' => $laporan->id,
                        'user_id' => auth()->id(),
                        'status_lama' => $lama,
                        'status_baru' => $baru,
                    ]);
                }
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
