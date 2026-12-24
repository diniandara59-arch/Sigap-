<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::orderBy('nama')->get();
        return view('admin.kategori.index', compact('kategoris'));
    }

    public function create()
    {
        return view('admin.kategori.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
        ]);
        Kategori::create($data);
        return redirect()->route('admin.kategori.index')->with('success', 'Kategori ditambahkan.');
    }

    public function edit(Kategori $kategori)
    {
        return view('admin.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
        ]);
        $kategori->update($data);
        return redirect()->route('admin.kategori.index')->with('success', 'Kategori diperbarui.');
    }

   public function destroy(Kategori $kategori)
{
    try {
        $kategori->delete();
    } catch (QueryException $e) {
        return redirect()->route('admin.kategori.index')
            ->with('error', 'Kategori tidak bisa dihapus karena masih dipakai laporan.');
    }

    return redirect()->route('admin.kategori.index')->with('success', 'Kategori dihapus.');
}
}
