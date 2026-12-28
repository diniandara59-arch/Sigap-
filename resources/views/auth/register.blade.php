@extends('layouts.app')
@section('title', 'Daftar')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h4 class="mb-1">Registrasi Akun SIGAP</h4>
                <p class="text-muted">Silakan isi data diri untuk membuat akun warga.</p>

                <form action="{{ route('register.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <input type="text" id="name" name="name" class="form-control"
                               value="{{ old('name') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" class="form-control"
                               value="{{ old('email') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="no_hp" class="form-label">Nomor HP</label>
                        <input type="text" id="no_hp" name="no_hp" class="form-control"
                               value="{{ old('no_hp') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="rt_id" class="form-label">Pilih RT / RW</label>
                        <select id="rt_id" name="rt_id" class="form-select" required>
                            <option value="">-- Pilih RT / RW --</option>
                            @foreach ($rts as $rt)
                                <option value="{{ $rt->id }}"
                                    {{ old('rt_id') == $rt->id ? 'selected' : '' }}>
                                    {{ $rt->nama_rt }} / {{ $rt->nama_rw }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" id="password" name="password"
                                   class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                            <input type="password" id="password_confirmation"
                                   name="password_confirmation" class="form-control" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Daftar</button>
                </form>

                <p class="mt-3 mb-0 text-center">
                    Sudah punya akun? <a href="/login">Masuk</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
