@csrf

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
