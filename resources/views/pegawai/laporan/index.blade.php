@extends('layouts.app')

@section('title', 'Semua Laporan')

@section('content')
<h3 class='mb-3'>Semua Laporan Warga</h3>

<table class='table table-bordered bg-white'>
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Pelapor</th>
            <th>Judul</th>
            <th>Kategori</th>
            <th>RT/RW</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($laporans as $l)
            <tr>
                <td>{{ $l->tanggal_lapor }}</td>
                <td>{{ $l->user->name ?? '-' }}</td>
                <td>{{ $l->judul }}</td>
                <td>{{ $l->kategori->nama ?? '-' }}</td>
                <td>{{ $l->rt->nama_rt ?? '-' }} / {{ $l->rt->nama_rw ?? '-' }}</td>
                <td>
                    <span class='badge text-bg-{{ $l->status === 'selesai' ? 'success' : ($l->status === 'diproses' ? 'warning' : 'secondary') }}'>{{ $l->status }}</span>
                </td>
                <td><a href='{{ route('pegawai.laporan.show', $l) }}' class='btn btn-sm btn-info'>Detail</a></td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection
