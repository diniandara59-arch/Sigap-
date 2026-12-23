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
