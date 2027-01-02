@extends('layouts.app')

@section('title', 'Semua Laporan')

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
        <h3 class="fw-bold mb-0">Semua Laporan Warga</h3>
        <small class="text-muted">Kelola laporan masuk, unggah bukti tindak lanjut, dan pantau penilaian warga.</small>
    </div>
</div>

{{-- Filter Bar --}}
<div class="card shadow-sm border-0 mb-3">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('pegawai.laporan.index') }}" class="row g-2 align-items-end">
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua status</option>
                    @foreach(['dilaporkan', 'diproses', 'selesai'] as $s)
                        <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Kategori</label>
                <select name="kategori_id" class="form-select form-select-sm">
                    <option value="">Semua kategori</option>
                    @foreach($kategoris as $k)
                        <option value="{{ $k->id }}" @selected(request('kategori_id') == $k->id)>{{ $k->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Dari Tanggal</label>
                <input type="date" name="dari" class="form-control form-control-sm" value="{{ request('dari') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Sampai Tanggal</label>
                <input type="date" name="sampai" class="form-control form-control-sm" value="{{ request('sampai') }}">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary flex-fill">Terapkan</button>
                <a href="{{ route('pegawai.laporan.index') }}" class="btn btn-sm btn-outline-secondary flex-fill">Reset</a>
            </div>
        </form>
    </div>
</div>

{{-- Tabel Laporan --}}
<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Tanggal</th>
                    <th>Pelapor</th>
                    <th>Judul & Lokasi</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Rating</th>
                    <th class="text-end pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporans as $l)
                    <tr>
                        <td class="ps-3 text-nowrap text-muted small">
                            {{ \Carbon\Carbon::parse($l->tanggal_lapor)->format('d M Y') }}
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $l->user->name ?? '-' }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ \Illuminate\Support\Str::limit($l->judul, 42) }}</div>
                            <small class="text-muted">
                                @if($l->rt)
                                    {{ $l->rt->nama_rt }} / {{ $l->rt->nama_rw }}
                                @else
                                    -
                                @endif
                                @if($l->alamat_detail)
                                    — {{ \Illuminate\Support\Str::limit($l->alamat_detail, 30) }}
                                @endif
                            </small>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">
                                {{ $l->kategori->nama ?? '-' }}
                            </span>
                        </td>
                        <td>
                            <span class="badge text-bg-{{ $warnaStatus[$l->status] ?? 'secondary' }}">
                                {{ ucfirst($l->status) }}
                            </span>
                        </td>
                        <td class="small">
                            @if($l->rating)
                                <span class="badge text-bg-primary">{{ $l->rating }}/10</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-end pe-3 text-nowrap">
                            <a href="{{ route('pegawai.laporan.show', $l) }}" class="btn btn-sm btn-outline-primary">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            Tidak ada laporan yang sesuai dengan filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($laporans->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $laporans->links() }}
        </div>
    @endif
</div>
@endsection
