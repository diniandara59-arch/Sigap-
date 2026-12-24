@csrf
<div class='mb-3'>
    <label for='judul' class='form-label'>Judul</label>
    <input type='text' id='judul' name='judul' class='form-control' maxlength='150' value='{{ old('judul', $laporan->judul ?? '') }}'>
</div>
<div class='row'>
    <div class='col-md-6 mb-3'>
        <label for='kategori_id' class='form-label'>Kategori</label>
        <select id='kategori_id' name='kategori_id' class='form-select'>
            <option value=''>Pilih kategori</option>
            @foreach($kategoris as $k)
                <option value='{{ $k->id }}' @selected(old('kategori_id', $laporan->kategori_id ?? '') == $k->id)>{{ $k->nama }}</option>
            @endforeach
        </select>
    </div>
    <div class='col-md-6 mb-3'>
        <label for='rt_id' class='form-label'>RT/RW</label>
        <select id='rt_id' name='rt_id' class='form-select'>
            <option value=''>Pilih RT/RW</option>
            @foreach($rts as $rt)
                <option value='{{ $rt->id }}' @selected(old('rt_id', $laporan->rt_id ?? '') == $rt->id)>{{ $rt->nama_rw }} / {{ $rt->nama_rt }}</option>
            @endforeach
        </select>
    </div>
</div>
<div class='mb-3'>
    <label for='deskripsi' class='form-label'>Deskripsi</label>
    <textarea id='deskripsi' name='deskripsi' rows='4' class='form-control'>{{ old('deskripsi', $laporan->deskripsi ?? '') }}</textarea>
</div>
<div class='mb-3'>
    <label for='foto' class='form-label'>Foto bukti (maks 2 MB)</label>
    <input type='file' id='foto' name='foto' class='form-control' accept='image/*'>
</div>
<button class='btn btn-primary'>Simpan</button>
<a href='{{ route('warga.laporan.index') }}' class='btn btn-secondary'>Batal</a>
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
