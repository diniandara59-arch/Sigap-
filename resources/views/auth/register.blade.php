@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-sm-10 col-md-8 col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <span class="badge rounded-pill mb-2 px-3 py-2 fw-semibold" style="background-color: #E8EEF5; color: #1B365D; font-size: 0.72rem;">
                            Portal Resmi Kelurahan Kemiri
                        </span>
                        <h1 class="h4 fw-bold text-dark mb-1">Registrasi Akun SIGAP</h1>
                        <p class="text-muted small mb-0">Silakan isi data diri yang valid untuk membuat akun warga.</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger py-2 small" role="alert">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('register.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label fw-medium">Nama Lengkap</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}"
                                class="form-control @error('name') is-invalid @enderror"
                                placeholder="Sesuai KTP" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-medium">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                class="form-control @error('email') is-invalid @enderror"
                                placeholder="nama@email.com" required>
                        </div>

                        <div class="mb-3">
                            <label for="tanggal_lahir" class="form-label fw-medium">Tanggal Lahir</label>
                            <input type="date" id="tanggal_lahir" name="tanggal_lahir"
                                value="{{ old('tanggal_lahir') }}"
                                max="{{ now()->subYears(17)->format('Y-m-d') }}"
                                class="form-control @error('tanggal_lahir') is-invalid @enderror" required>
                            <small class="text-muted">Pendaftaran warga minimal berusia 17 tahun.</small>
                            @error('tanggal_lahir')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="no_hp" class="form-label fw-medium">Nomor HP</label>
                            <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}"
                                class="form-control @error('no_hp') is-invalid @enderror"
                                placeholder="Contoh: 081234567890" required>
                        </div>

                        <div class="mb-3">
                            <label for="rt_id" class="form-label fw-medium">Pilih RT / RW</label>
                            <select id="rt_id" name="rt_id" class="form-select @error('rt_id') is-invalid @enderror" required>
                                <option value="">-- Pilih RT / RW --</option>
                                @foreach ($rts as $rt)
                                    <option value="{{ $rt->id }}" {{ old('rt_id') == $rt->id ? 'selected' : '' }}>
                                        {{ $rt->nama_rt }} / {{ $rt->nama_rw }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-medium">Password</label>
                            <input type="password" id="password" name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Minimal 8 karakter" required>
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label fw-medium">Konfirmasi Password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                class="form-control" placeholder="Ulangi password" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 fw-semibold py-2">
                            Daftar
                        </button>
                    </form>

                    <div class="text-center mt-4 pt-3 border-top">
                        <p class="text-muted small mb-2">
                            Sudah punya akun?
                            <a href="{{ route('login') }}" class="text-decoration-none fw-semibold" style="color: #1B365D;">
                                Masuk di sini
                            </a>
                        </p>
                        <p class="text-muted mb-0" style="font-size: 0.75rem;">
                            🔒 Data pribadi Anda dilindungi dan hanya digunakan untuk verifikasi laporan.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
