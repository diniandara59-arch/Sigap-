<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\RiwayatStatus;
use App\Models\Rt;
use Illuminate\Http\Request;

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

    public function create()
    {
        return view('warga.laporan.create', $this->dataForm());
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan());

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('laporan', 'public');
        }

        $data['user_id'] = auth()->id();
        $data['status'] = 'dilaporkan';
        $data['tanggal_lapor'] = now()->toDateString();

        $laporan = Laporan::create($data);

        RiwayatStatus::create([
            'laporan_id' => $laporan->id,
            'user_id' => auth()->id(),
            'status_lama' => null,
            'status_baru' => 'dilaporkan',
        ]);

        return redirect()->route('warga.laporan.index')->with('success', 'Laporan berhasil dikirim.');
    }
    public function show(Laporan $laporan)
    {
        $this->pastikanMilikSendiri($laporan);

        $laporan->load(['kategori', 'rt', 'tanggapans.user', 'riwayatStatuses']);

        return view('warga.laporan.show', compact('laporan'));
    }

    // Warga hanya boleh membuka laporannya sendiri.
    private function pastikanMilikSendiri(Laporan $laporan): void
    {
        abort_if($laporan->user_id !== auth()->id(), 403);
    }
    
    private function aturan(): array
    {
        return [
            'judul' => 'required|string|max:150',
            'deskripsi' => 'required|string',
            'kategori_id' => 'required|exists:kategoris,id',
            'rt_id' => 'required|exists:rts,id',
            'foto' => 'nullable|image|max:2048',
        ];
    }

    private function dataForm(): array
    {
        return [
            'kategoris' => Kategori::orderBy('nama')->get(),
            'rts' => Rt::orderBy('nama_rw')->orderBy('nama_rt')->get(),
        ];
    }
}
