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
        <a href="{{ route('warga.laporan.index') }}" class="text-decoration-none small text-muted">
            &larr; Kembali ke Laporan Saya
        </a>
        <h3 class="fw-bold mb-0 mt-1">{{ $laporan->judul }}</h3>
    </div>
    <div class="d-flex align-items-center gap-2">
        <span class="badge text-bg-{{ $warnaStatus[$laporan->status] ?? 'secondary' }} fs-6 px-3 py-2">
            {{ ucfirst($laporan->status) }}
        </span>
        @if($laporan->status === 'dilaporkan')
            <a href="{{ route('warga.laporan.edit', $laporan) }}" class="btn btn-sm btn-warning">Edit</a>
            <form method="POST" action="{{ route('warga.laporan.destroy', $laporan) }}" class="d-inline" onsubmit="return confirm('Hapus laporan ini?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-danger">Hapus</button>
            </form>
        @endif
    </div>
</div>

{{-- Informasi Utama & Foto Before-After --}}
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-4">
        <div class="row g-3 mb-3 text-muted small border-bottom pb-3">
            <div class="col-md-3">
                <div class="fw-semibold text-dark">Pelapor</div>
                <div>{{ $laporan->user->name ?? auth()->user()->name }}</div>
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
                            Belum ada foto tindak lanjut dari pegawai.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Penilaian Warga (muncul jika status selesai) --}}
@if($laporan->status === 'selesai')
    <div class="card shadow-sm border-0 mb-4 border-start border-4 border-primary">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-1">Penilaian Respon Pemerintah</h5>
            <p class="text-muted small mb-3">Beri nilai 1–10 terhadap kecepatan dan kualitas penanganan laporan ini.</p>

            @if($laporan->rating)
                <div class="d-flex align-items-center gap-3 mb-2">
                    <span class="badge text-bg-primary fs-5 px-3 py-2">{{ $laporan->rating }} / 10</span>
                    <span class="text-success fw-semibold small">Terima kasih atas penilaian Anda!</span>
                </div>
                @if($laporan->ulasan_rating)
                    <div class="bg-light rounded p-3 mt-2 small">
                        <strong>Ulasan:</strong> {{ $laporan->ulasan_rating }}
                    </div>
                @endif
            @else
                <form method="POST" action="{{ route('warga.laporan.rating', $laporan) }}">
                    @csrf
                    <div class="mb-3">
                        <label for="rating" class="form-label fw-semibold">Nilai (1 = Sangat Kurang, 10 = Sangat Baik)</label>
                        <select name="rating" id="rating" class="form-select @error('rating') is-invalid @enderror" required style="max-width: 240px;">
                            <option value="">-- Pilih Nilai --</option>
                            @for($i = 10; $i >= 1; $i--)
                                <option value="{{ $i }}" {{ old('rating') == $i ? 'selected' : '' }}>{{ $i }} / 10</option>
                            @endfor
                        </select>
                        @error('rating')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="ulasan_rating" class="form-label fw-semibold">Ulasan / Masukan (Opsional)</label>
                        <textarea name="ulasan_rating" id="ulasan_rating" rows="2" class="form-control @error('ulasan_rating') is-invalid @enderror" placeholder="Tuliskan masukan Anda terkait penanganan laporan...">{{ old('ulasan_rating') }}</textarea>
                        @error('ulasan_rating')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Kirim Penilaian</button>
                </form>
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
                    <p class="text-muted small mb-0">Belum ada tanggapan dari pegawai.</p>
                @endforelse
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
                            <div class="text-muted">{{ $r->created_at->format('d M Y, H:i') }}</div>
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
