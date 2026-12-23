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
<h3 class='mb-3'>Laporan Saya</h3>
<div class='table-responsive'>
    <table id='tabel-laporan' class='table table-bordered bg-white'>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($laporans as $l)
                <tr>
                    <td class='text-nowrap'>{{ $l->tanggal_lapor }}</td>
                    <td>{{ $l->judul }}</td>
                    <td>{{ $l->kategori->nama ?? '-' }}</td>
                    <td><span class='badge text-bg-{{ $warnaStatus[$l->status] ?? 'secondary' }}'>{{ $l->status }}</span></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
