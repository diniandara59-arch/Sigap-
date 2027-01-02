@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-sm-10 col-md-7 col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <span class="badge rounded-pill mb-2 px-3 py-2 fw-semibold" style="background-color: #E8EEF5; color: #1B365D; font-size: 0.72rem;">
                            Portal Resmi Kelurahan Kemiri
                        </span>
                        <h1 class="h4 fw-bold text-dark mb-1">Masuk ke SIGAP</h1>
                        <p class="text-muted small mb-0">Gunakan akun terdaftar untuk mengakses layanan pengaduan warga.</p>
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

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label fw-medium">Email</label>
                            <input type="email" id="email" name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}" autocomplete="username"
                                placeholder="nama@email.com" required autofocus>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label fw-medium">Password</label>
                            <input type="password" id="password" name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                autocomplete="current-password"
                                placeholder="Masukkan password Anda" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 fw-semibold py-2">
                            Masuk
                        </button>
                    </form>

                    <div class="text-center mt-4 pt-3 border-top">
                        <p class="text-muted small mb-2">
                            Belum punya akun warga?
                            <a href="{{ route('register') }}" class="text-decoration-none fw-semibold" style="color: #1B365D;">
                                Daftar di sini
                            </a>
                        </p>
                        <p class="text-muted mb-0" style="font-size: 0.75rem;">
                            🔒 Sesi dan kata sandi Anda dienkripsi untuk menjaga keamanan data pribadi.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
