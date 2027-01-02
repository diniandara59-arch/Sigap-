@csrf

<div class="mb-3">
    <label for="judul" class="form-label fw-semibold">Judul Laporan</label>
    <input type="text"
           id="judul"
           name="judul"
           class="form-control @error('judul') is-invalid @enderror"
           maxlength="150"
           placeholder="Contoh: Lampu jalan mati di depan gang"
           value="{{ old('judul', $laporan->judul ?? '') }}"
           required>
    @error('judul')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="kategori_id" class="form-label fw-semibold">Kategori</label>
        <select id="kategori_id" name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror" required>
            <option value="">-- Pilih kategori --</option>
            @foreach($kategoris as $k)
                <option value="{{ $k->id }}" @selected(old('kategori_id', $laporan->kategori_id ?? '') == $k->id)>
                    {{ $k->nama }}
                </option>
            @endforeach
        </select>
        @error('kategori_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="rt_id" class="form-label fw-semibold">RT / RW</label>
        <select id="rt_id" name="rt_id" class="form-select @error('rt_id') is-invalid @enderror" required>
            <option value="">-- Pilih RT/RW --</option>
            @foreach($rts as $rt)
                <option value="{{ $rt->id }}" @selected(old('rt_id', $laporan->rt_id ?? '') == $rt->id)>
                    {{ $rt->nama_rt }} / {{ $rt->nama_rw }}
                </option>
            @endforeach
        </select>
        @error('rt_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-3">
    <label for="alamat_detail" class="form-label fw-semibold">Alamat Detail / Patokan Lokasi (Opsional)</label>
    <input type="text"
           id="alamat_detail"
           name="alamat_detail"
           class="form-control @error('alamat_detail') is-invalid @enderror"
           maxlength="255"
           placeholder="Contoh: Jl. Ketintang No. 12, depan mushola"
           value="{{ old('alamat_detail', $laporan->alamat_detail ?? '') }}">
    @error('alamat_detail')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="deskripsi" class="form-label fw-semibold">Deskripsi</label>
    <textarea id="deskripsi"
              name="deskripsi"
              rows="4"
              class="form-control @error('deskripsi') is-invalid @enderror"
              placeholder="Jelaskan kondisi fasilitas yang dikeluhkan..."
              required>{{ old('deskripsi', $laporan->deskripsi ?? '') }}</textarea>
    @error('deskripsi')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-4">
    <label for="foto" class="form-label fw-semibold">Foto Bukti / Sebelum (maks. 2 MB)</label>
    <input type="file" id="foto" name="foto" class="form-control @error('foto') is-invalid @enderror" accept="image/*">
    @error('foto')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    @if(!empty($laporan?->foto))
        <div class="mt-2">
            <small class="text-muted d-block mb-1">Foto saat ini:</small>
            <img src="{{ asset('storage/' . $laporan->foto) }}"
                 alt="Foto bukti saat ini"
                 class="img-thumbnail"
                 style="max-height: 150px; object-fit: cover;">
        </div>
    @endif
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('warga.laporan.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
