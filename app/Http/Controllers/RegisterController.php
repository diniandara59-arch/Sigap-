<?php

namespace App\Http\Controllers;

use App\Models\Rt;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        $rts = Rt::where('nama_rw', 'RW 05')->orderBy('nama_rt')->get();

        return view('auth.register', compact('rts'));
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'tanggal_lahir' => ['required', 'date', 'before_or_equal:' . now()->subYears(17)->format('Y-m-d')],
            'password' => ['required', 'confirmed', Password::min(8)],
            'no_hp' => ['required', 'string', 'max:20'],
            'rt_id' => ['required', 'exists:rts,id'],
        ], [
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.before_or_equal' => 'Maaf, pendaftaran warga minimal berusia 17 tahun.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'tanggal_lahir' => $validated['tanggal_lahir'],
            'password' => $validated['password'],
            'no_hp' => $validated['no_hp'],
            'rt_id' => $validated['rt_id'],
            'role' => 'warga',
        ]);

        Auth::login($user);

        return redirect('/')->with('success', 'Registrasi berhasil!');
    }
}
