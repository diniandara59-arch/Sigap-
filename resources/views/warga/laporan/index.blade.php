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
<div class='d-flex justify-content-between mb-3'>
    <h3>Laporan Saya</h3>
    <a href='{{ route('warga.laporan.create') }}' class='btn btn-primary'>Buat Laporan</a>
</div>
<div class='table-responsive'>
    <table id='tabel-laporan' class='table table-bordered bg-white'>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($laporans as $l)
                <tr>
                    <td class='text-nowrap'>{{ $l->tanggal_lapor }}</td>
                    <td>{{ $l->judul }}</td>
                    <td>{{ $l->kategori->nama ?? '-' }}</td>
                    <td><span class='badge text-bg-{{ $warnaStatus[$l->status] ?? 'secondary' }}'>{{ $l->status }}</span></td>
                    <td><a href='{{ route('warga.laporan.show', $l) }}' class='btn btn-sm btn-info'>Detail</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
@extends('layouts.app')
@section('title', 'RT/RW')
@section('content')
<div class='d-flex justify-content-between mb-3'>
    <h3>Data RT/RW</h3>
    <a href='{{ route('admin.rt.create') }}' class='btn btn-primary'>Tambah</a>
</div>
<table class='table table-bordered bg-white'>
    <thead><tr><th>RW</th><th>RT</th><th width='160'>Aksi</th></tr></thead>
    <tbody>
    @foreach($rts as $r)
        <tr>
            <td>{{ $r->nama_rw }}</td>
            <td>{{ $r->nama_rt }}</td>
            <td>
                <a href='{{ route('admin.rt.edit', $r) }}' class='btn btn-sm btn-warning'>Edit</a>
                <form method='POST' action='{{ route('admin.rt.destroy', $r) }}' class='d-inline' data-confirm='Hapus RT/RW ini?'>
                    @csrf @method('DELETE')
                    <button class='btn btn-sm btn-danger'>Hapus</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
@endsection
