@csrf
fitur-auth

<div class="mb-3">
    <label class="form-label">Nama RT</label>
    <input type="text" name="nama_rt" class="form-control"
        value="{{ old('nama_rt', $rt->nama_rt ?? '') }}">
</div>

<div class="mb-3">
    <label class="form-label">Nama RW</label>
    <input type="text" name="nama_rw" class="form-control"
        value="{{ old('nama_rw', $rt->nama_rw ?? '') }}">
</div>

<button class="btn btn-primary">Simpan</button>
<a href="{{ route('admin.rt.index') }}" class="btn btn-secondary">Batal</a>
=======
<div class='row'>
    <div class='col-md-6 mb-3'>
        <label class='form-label'>RW</label>
        <input type='text' name='nama_rw' class='form-control' value='{{ old('nama_rw', $rt->nama_rw ?? '') }}'>
    </div>
    <div class='col-md-6 mb-3'>
        <label class='form-label'>RT</label>
        <input type='text' name='nama_rt' class='form-control' value='{{ old('nama_rt', $rt->nama_rt ?? '') }}'>
    </div>
</div>
<button class='btn btn-primary'>Simpan</button>
<a href='{{ route('admin.rt.index') }}' class='btn btn-secondary'>Batal</a>
main
