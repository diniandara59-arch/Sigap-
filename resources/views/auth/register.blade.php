<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Warga - SIGAP</title>
</head>
<body>
    <h1>Registrasi Akun SIGAP</h1>
    <p>Silakan isi data diri untuk membuat akun warga.</p>

    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register.store') }}" method="POST">
        @csrf

        <div>
            <label for="name">Nama Lengkap</label>
            <input type="text" id="name" name="name"
                   value="{{ old('name') }}" required>
        </div>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email"
                   value="{{ old('email') }}" required>
        </div>

        <div>
            <label for="no_hp">Nomor HP</label>
            <input type="text" id="no_hp" name="no_hp"
                   value="{{ old('no_hp') }}" required>
        </div>

        <div>
            <label for="rt_id">Pilih RT / RW</label>
            <select id="rt_id" name="rt_id" required>
                <option value="">-- Pilih RT / RW --</option>
                @foreach ($rts as $rt)
                    <option value="{{ $rt->id }}"
                        {{ old('rt_id') == $rt->id ? 'selected' : '' }}>
                        {{ $rt->nama_rt }} / {{ $rt->nama_rw }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>

        <div>
            <label for="password_confirmation">Konfirmasi Password</label>
            <input type="password" id="password_confirmation"
                   name="password_confirmation" required>
        </div>

        <button type="submit">Daftar</button>
    </form>
</body>
</html>
