@extends('layouts.app')

@section('title', 'Detail Laporan')

@section('content')
@php
    $warnaStatus = [
        'dilaporkan' => 'secondary',
        'diproses' => 'warning',
        'selesai' => 'success',
        'ditolak' => 'danger',
    ];
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div>
        <a href="{{ route('pegawai.laporan.index') }}" class="text-decoration-none small text-muted">
            &larr; Kembali ke Semua Laporan
        </a>
        <h3 class="fw-bold mb-0 mt-1">{{ $laporan->judul }}</h3>
    </div>
    <span class="badge text-bg-{{ $warnaStatus[$laporan->status] ?? 'secondary' }} fs-6 px-3 py-2">
        {{ ucfirst($laporan->status) }}
    </span>
</div>

{{-- Informasi Utama & Foto Before-After --}}
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-4">
        <div class="row g-3 mb-3 text-muted small border-bottom pb-3">
            <div class="col-md-3">
                <div class="fw-semibold text-dark">Pelapor</div>
                <div>{{ $laporan->user->name ?? '-' }}</div>
            </div>
            <div class="col-md-3">
                <div class="fw-semibold text-dark">Tanggal Lapor</div>
                <div>{{ \Carbon\Carbon::parse($laporan->tanggal_lapor)->format('d M Y') }}</div>
            </div>
            <div class="col-md-3">
                <div class="fw-semibold text-dark">Kategori</div>
                <div>{{ $laporan->kategori->nama ?? '-' }}</div>
            </div>
            <div class="col-md-3">
                <div class="fw-semibold text-dark">Lokasi (RT / RW)</div>
                <div>
                    @if($laporan->rt)
                      {{ $laporan->rt->nama_rt }} / {{ $laporan->rt->nama_rw }}
                    @else
                        -
                    @endif
                </div>
            </div>
            @if($laporan->alamat_detail)
                <div class="col-12">
                    <div class="fw-semibold text-dark">Alamat Detail / Patokan</div>
                    <div>{{ $laporan->alamat_detail }}</div>
                </div>
            @endif
        </div>

        <h6 class="fw-bold mb-2">Deskripsi Laporan</h6>
        <p class="mb-4">{{ $laporan->deskripsi }}</p>

        {{-- Foto Before & After --}}
        <h6 class="fw-bold mb-3">Dokumentasi Foto (Before – After)</h6>
        <div class="row g-3">
            <div class="col-md-6">
                <div class="border rounded p-2 h-100 bg-light">
                    <div class="small fw-semibold text-muted mb-2">Foto Sebelum (Before)</div>
                    @if($laporan->foto)
                        <img src="{{ asset('storage/' . $laporan->foto) }}"
                             alt="Foto bukti laporan (before)"
                             class="img-fluid rounded w-100 mb-2"
                             style="max-height: 300px; object-fit: cover;">
                        <a href="{{ asset('storage/' . $laporan->foto) }}" download class="btn btn-sm btn-outline-primary">
                            Unduh Foto Before
                        </a>
                    @else
                        <div class="text-center text-muted py-5 small">Tidak ada foto yang dilampirkan.</div>
                    @endif
                </div>
            </div>

            <div class="col-md-6">
                <div class="border rounded p-2 h-100 bg-light">
                    <div class="small fw-semibold text-muted mb-2">Foto Sesudah (After)</div>
                    @if($laporan->foto_after)
                        <img src="{{ asset('storage/' . $laporan->foto_after) }}"
                             alt="Foto bukti selesai (after)"
                             class="img-fluid rounded w-100 mb-2"
                             style="max-height: 300px; object-fit: cover;">
                        <a href="{{ asset('storage/' . $laporan->foto_after) }}" download class="btn btn-sm btn-outline-success">
                            Unduh Foto After
                        </a>
                    @else
                        <div class="text-center text-muted py-5 small">
                            Belum ada foto tindak lanjut. Unggah pada form di bawah.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Form Ubah Status & Upload Foto After --}}
<div class="card shadow-sm border-0 mb-4 border-start border-4 border-primary">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-1">Perbarui Status & Foto Tindak Lanjut</h5>
        <p class="text-muted small mb-3">Ubah status pengerjaan laporan dan unggah foto hasil perbaikan (after).</p>

        <form method="POST" action="{{ route('pegawai.laporan.status', $laporan) }}" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="status" class="form-label fw-semibold small">Status Laporan</label>
                    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                        @foreach(['dilaporkan', 'diproses', 'selesai'] as $s)
                            <option value="{{ $s }}" @selected($laporan->status === $s)>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-5">
                    <label for="foto_after" class="form-label fw-semibold small">Foto Sesudah / After (Opsional, maks. 2MB)</label>
                    <input type="file" name="foto_after" id="foto_after" accept="image/*" class="form-control @error('foto_after') is-invalid @enderror">
                    @error('foto_after')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Penilaian dari Warga (muncul jika sudah diberi rating) --}}
@if($laporan->rating)
    <div class="card shadow-sm border-0 mb-4 border-start border-4 border-success">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-2">Penilaian dari Warga</h5>
            <div class="d-flex align-items-center gap-3 mb-2">
                <span class="badge text-bg-success fs-5 px-3 py-2">{{ $laporan->rating }} / 10</span>
                <span class="text-muted small">Dari pelapor: <strong>{{ $laporan->user->name ?? '-' }}</strong></span>
            </div>
            @if($laporan->ulasan_rating)
                <div class="bg-light rounded p-3 mt-2 small">
                    <strong>Ulasan:</strong> {{ $laporan->ulasan_rating }}
                </div>
            @endif
        </div>
    </div>
@endif

{{-- Tanggapan & Riwayat Status --}}
<div class="row g-4">
    <div class="col-md-7">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Tanggapan</h5>

                @forelse($laporan->tanggapans as $t)
                    <div class="border rounded p-3 mb-2 bg-light">
                        <div class="mb-1">{{ $t->isi }}</div>
                        <small class="text-muted">
                            <strong>{{ $t->user->name ?? 'Pegawai' }}</strong> &bull;
                            {{ $t->created_at->format('d M Y, H:i') }}
                        </small>
                    </div>
                @empty
                    <p class="text-muted small">Belum ada tanggapan.</p>
                @endforelse

                <form method="POST" action="{{ route('pegawai.laporan.tanggapan', $laporan) }}" class="mt-3 pt-3 border-top">
                    @csrf
                    <label for="isi" class="form-label fw-semibold small">Tambah Tanggapan</label>
                    <textarea name="isi" id="isi" rows="3" class="form-control mb-2 @error('isi') is-invalid @enderror" placeholder="Tulis tanggapan untuk warga..." required></textarea>
                    @error('isi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <button type="submit" class="btn btn-success btn-sm">Kirim Tanggapan</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Riwayat Status</h5>
                <ul class="list-group list-group-flush small">
                    @forelse($laporan->riwayatStatuses as $r)
                        <li class="list-group-item px-0">
                            <div class="fw-semibold">
                                {{ $r->status_lama ? ucfirst($r->status_lama) : 'Awal' }}
                                &rarr;
                                <span class="text-primary">{{ ucfirst($r->status_baru) }}</span>
                            </div>
                            <div class="text-muted">
                                {{ $r->created_at->format('d M Y, H:i') }}
                                @if($r->user)
                                    &bull; {{ $r->user->name }}
                                @endif
                            </div>
                        </li>
                    @empty
                        <li class="list-group-item px-0 text-muted">Belum ada riwayat perubahan status.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
