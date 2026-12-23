@csrf
<div class='mb-3'>
    <label class='form-label'>Nama</label>
    <input type='text' name='nama' class='form-control' value='{{ old('nama', $kategori->nama ?? '') }}'>
</div>
<div class='mb-3'>
    <label class='form-label'>Deskripsi</label>
    <textarea name='deskripsi' class='form-control' rows='3'>{{ old('deskripsi', $kategori->deskripsi ?? '') }}</textarea>
</div>
<button class='btn btn-primary'>Simpan</button>
<a href='{{ route('admin.kategori.index') }}' class='btn btn-secondary'>Batal</a>
