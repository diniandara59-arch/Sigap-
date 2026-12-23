<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function beranda()
    {
        return redirect(Auth::check() ? $this->halamanUtama(Auth::user()) : route('login'));
    }

    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (! Auth::attempt($data)) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended($this->halamanUtama(Auth::user()));
    }

    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda sudah keluar.');
    }

    // Tiap peran punya halaman utama sendiri.
    private function halamanUtama(User $user): string
    {
        return match ($user->role) {
            'admin' => route('admin.kategori.index'),
            'pegawai' => route('pegawai.dashboard'),
            default => route('warga.laporan.index'),
        };
    }
}
