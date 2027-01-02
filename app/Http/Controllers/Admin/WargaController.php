<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class WargaController extends Controller
{
    public function index(Request $request)
    {
        $wargas = User::with('rt')
            ->withCount('laporans')
            ->where('role', 'warga')
            ->when($request->q, function ($query, $q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.warga.index', compact('wargas'));
    }

    public function destroy(User $warga)
    {
        abort_if($warga->role !== 'warga', 404);

        try {
            $warga->delete();
        } catch (QueryException $e) {
            return redirect()->route('admin.warga.index')
                ->with('error', 'Akun warga tidak bisa dihapus karena sudah memiliki riwayat laporan.');
        }

        return redirect()->route('admin.warga.index')->with('success', 'Akun warga dihapus.');
    }
}
