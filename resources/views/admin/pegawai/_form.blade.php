@csrf
<div class='mb-3'>
    <label class='form-label'>Nama</label>
    <input type='text' name='name' class='form-control' value='{{ old('name', $pegawai->name ?? '') }}'>
</div>
<div class='mb-3'>
    <label class='form-label'>Email</label>
    <input type='email' name='email' class='form-control' value='{{ old('email', $pegawai->email ?? '') }}'>
</div>
<div class='mb-3'>
    <label class='form-label'>No HP</label>
    <input type='text' name='no_hp' class='form-control' value='{{ old('no_hp', $pegawai->no_hp ?? '') }}'>
</div>
<div class='row'>
    <div class='col-md-6 mb-3'>
        <label class='form-label'>Password @isset($pegawai)<small class='text-muted'>(kosongkan kalau tidak diubah)</small>@endisset</label>
        <input type='password' name='password' class='form-control'>
    </div>
    <div class='col-md-6 mb-3'>
        <label class='form-label'>Ulangi Password</label>
        <input type='password' name='password_confirmation' class='form-control'>
    </div>
</div>
<button class='btn btn-primary'>Simpan</button>
<a href='{{ route('admin.pegawai.index') }}' class='btn btn-secondary'>Batal</a>
