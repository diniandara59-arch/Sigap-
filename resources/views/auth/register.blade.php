<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Warga - SIGAP</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100 py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-10 col-md-8 col-lg-5">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <h1 class="h4 fw-bold text-dark mb-1">Registrasi Akun SIGAP</h1>
                            <p class="text-muted small mb-0">Silakan isi data diri untuk membuat akun warga.</p>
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
                                    class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label fw-medium">Email</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}"
                                    class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label for="no_hp" class="form-label fw-medium">Nomor HP</label>
                                <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}"
                                    class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label for="rt_id" class="form-label fw-medium">Pilih RT / RW</label>
                                <select id="rt_id" name="rt_id" class="form-select" required>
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
                                    class="form-control" required>
                            </div>

                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label fw-medium">Konfirmasi Password</label>
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                    class="form-control" required>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 fw-semibold py-2">
                                Daftar
                            </button>
                        </form>

                        <p class="text-center text-muted small mt-4 mb-0">
                            Sudah punya akun?
                            <a href="{{ route('login') }}" class="text-decoration-none fw-medium">Masuk di sini</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
