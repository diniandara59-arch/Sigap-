<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\RiwayatStatus;
use App\Models\Rt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{
    public function index()
    {
        $laporans = Laporan::with(['kategori', 'rt'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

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

        $laporan->load(['user', 'kategori', 'rt', 'tanggapans.user', 'riwayatStatuses']);

        return view('warga.laporan.show', compact('laporan'));
    }

    // Warga hanya boleh membuka laporannya sendiri.
    private function pastikanMilikSendiri(Laporan $laporan): void
    {
        abort_if($laporan->user_id !== auth()->id(), 403);
    }

    public function edit(Laporan $laporan)
    {
        $this->pastikanMilikSendiri($laporan);
        $this->pastikanMasihDilaporkan($laporan);

        return view('warga.laporan.edit', $this->dataForm() + ['laporan' => $laporan]);
    }

    public function update(Request $request, Laporan $laporan)
    {
        $this->pastikanMilikSendiri($laporan);
        $this->pastikanMasihDilaporkan($laporan);

        $data = $request->validate($this->aturan());

        if ($request->hasFile('foto')) {
            if ($laporan->foto) {
                Storage::disk('public')->delete($laporan->foto);
            }

            $data['foto'] = $request->file('foto')->store('laporan', 'public');
        }

        $laporan->update($data);

        return redirect()->route('warga.laporan.show', $laporan)->with('success', 'Laporan diperbarui.');
    }

    // Laporan yang sudah ditangani pegawai tidak boleh diubah atau dihapus.
    private function pastikanMasihDilaporkan(Laporan $laporan): void
    {
        abort_if($laporan->status !== 'dilaporkan', 403, 'Laporan sudah diproses dan tidak bisa diubah.');
    }

    public function destroy(Laporan $laporan)
    {
        $this->pastikanMilikSendiri($laporan);
        $this->pastikanMasihDilaporkan($laporan);

        if ($laporan->foto) {
            Storage::disk('public')->delete($laporan->foto);
        }

        $laporan->delete();

        return redirect()->route('warga.laporan.index')->with('success', 'Laporan dihapus.');
    }

    // Warga memberi penilaian (1-10) setelah laporan selesai.
    public function beriRating(Request $request, Laporan $laporan)
    {
        $this->pastikanMilikSendiri($laporan);
        abort_if($laporan->status !== 'selesai', 403, 'Penilaian hanya bisa diberikan setelah laporan selesai.');

        $data = $request->validate([
            'rating' => 'required|integer|min:1|max:10',
            'ulasan_rating' => 'nullable|string|max:1000',
        ]);

        $laporan->update($data);

        return redirect()->route('warga.laporan.show', $laporan)->with('success', 'Terima kasih! Penilaian Anda berhasil disimpan.');
    }

    private function aturan(): array
    {
        return [
            'judul' => 'required|string|max:150',
            'deskripsi' => 'required|string',
            'kategori_id' => 'required|exists:kategoris,id',
            'rt_id' => 'required|exists:rts,id',
            'alamat_detail' => 'nullable|string|max:255',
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
