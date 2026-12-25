<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rt;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class RtController extends Controller
{
    public function index()
    {
        $rts = Rt::orderBy('nama_rw')->orderBy('nama_rt')->get();
        return view('admin.rt.index', compact('rts'));
    }

    public function create()
    {
        return view('admin.rt.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_rt' => 'required|string|max:10',
            'nama_rw' => 'required|string|max:10',
        ]);
        Rt::create($data);
        return redirect()->route('admin.rt.index')->with('success', 'RT/RW ditambahkan.');
    }

    public function edit(Rt $rt)
    {
        return view('admin.rt.edit', compact('rt'));
    }

    public function update(Request $request, Rt $rt)
    {
        $data = $request->validate([
            'nama_rt' => 'required|string|max:10',
            'nama_rw' => 'required|string|max:10',
        ]);
        $rt->update($data);
        return redirect()->route('admin.rt.index')->with('success', 'RT/RW diperbarui.');
    }

    public function destroy(Rt $rt)
    {
        try {
            $rt->delete();
        } catch (QueryException $e) {
            return redirect()->route('admin.rt.index')
                ->with('error', 'RT/RW tidak bisa dihapus karena masih dipakai laporan atau warga.');
        }
        return redirect()->route('admin.rt.index')->with('success', 'RT/RW dihapus.');
    }
}
