@extends('layouts.app')

@section('title', 'Laporan Saya')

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
        <h3 class="fw-bold mb-0">Laporan Saya</h3>
        <small class="text-muted">Pantau status, foto tindak lanjut, dan beri penilaian laporan Anda.</small>
    </div>
    <a href="{{ route('warga.laporan.create') }}" class="btn btn-primary">
        + Buat Laporan
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table id="tabel-laporan" class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Tanggal</th>
                    <th>Judul & Lokasi</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Penilaian</th>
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
                            <div class="fw-semibold">{{ \Illuminate\Support\Str::limit($l->judul, 45) }}</div>
                            <small class="text-muted">
                                @if($l->rt)
                                    {{ $l->rt->nama_rt }} / {{ $l->rt->nama_rw }}
                                @endif
                                @if($l->alamat_detail)
                                    — {{ \Illuminate\Support\Str::limit($l->alamat_detail, 35) }}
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
                            @elseif($l->status === 'selesai')
                                <span class="text-muted fst-italic">Belum dinilai</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-end pe-3 text-nowrap">
                            <a href="{{ route('warga.laporan.show', $l) }}" class="btn btn-sm btn-outline-primary">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <div class="mb-2">Belum ada laporan yang Anda kirim.</div>
                            <a href="{{ route('warga.laporan.create') }}" class="btn btn-sm btn-primary">
                                Buat Laporan Pertama
                            </a>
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
