<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PegawaiController extends Controller
{
    public function index()
    {
        $pegawais = User::where('role', 'pegawai')->orderBy('name')->get();
        return view('admin.pegawai.index', compact('pegawais'));
    }

    public function create()
    {
        return view('admin.pegawai.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'no_hp' => 'nullable|string|max:20',
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'no_hp' => $data['no_hp'] ?? null,
            'role' => 'pegawai',
        ]);

        return redirect()->route('admin.pegawai.index')->with('success', 'Akun pegawai ditambahkan.');
    }

    public function edit(User $pegawai)
    {
        $this->pastikanPegawai($pegawai);
        return view('admin.pegawai.edit', compact('pegawai'));
    }

    public function update(Request $request, User $pegawai)
    {
        $this->pastikanPegawai($pegawai);

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $pegawai->id,
            'password' => 'nullable|string|min:8|confirmed',
            'no_hp' => 'nullable|string|max:20',
        ]);

        $pegawai->name = $data['name'];
        $pegawai->email = $data['email'];
        $pegawai->no_hp = $data['no_hp'] ?? null;

        if (! empty($data['password'])) {
            $pegawai->password = Hash::make($data['password']);
        }

        $pegawai->save();

        return redirect()->route('admin.pegawai.index')->with('success', 'Akun pegawai diperbarui.');
    }

    public function destroy(User $pegawai)
    {
        $this->pastikanPegawai($pegawai);

        try {
            $pegawai->delete();
        } catch (QueryException $e) {
            return redirect()->route('admin.pegawai.index')
                ->with('error', 'Akun tidak bisa dihapus karena sudah punya tanggapan atau riwayat status.');
        }

        return redirect()->route('admin.pegawai.index')->with('success', 'Akun pegawai dihapus.');
    }

    private function pastikanPegawai(User $user): void
    {
        abort_if($user->role !== 'pegawai', 404);
    }
}
