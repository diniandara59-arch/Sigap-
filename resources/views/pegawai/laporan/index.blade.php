@extends('layouts.app')

@section('title', 'Semua Laporan')

@section('content')
<h3 class='mb-3'>Semua Laporan Warga</h3>

<form method='GET' class='row g-2 mb-3'>
    <div class='col-md-2'>
        <select name='status' class='form-select'>
            <option value=''>Semua status</option>
            @foreach(['dilaporkan', 'diproses', 'selesai'] as $s)
                <option value='{{ $s }}' @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
    </div>
    <div class='col-md-3'>
        <select name='kategori_id' class='form-select'>
            <option value=''>Semua kategori</option>
            @foreach($kategoris as $k)
                <option value='{{ $k->id }}' @selected(request('kategori_id') == $k->id)>{{ $k->nama }}</option>
            @endforeach
        </select>
    </div>
    <div class='col-md-2'>
        <input type='date' name='dari' class='form-control' value='{{ request('dari') }}'>
    </div>
    <div class='col-md-2'>
        <input type='date' name='sampai' class='form-control' value='{{ request('sampai') }}'>
    </div>
    <div class='col-md-3'>
        <button class='btn btn-primary'>Terapkan</button>
        <a href='{{ route('pegawai.laporan.index') }}' class='btn btn-secondary'>Reset</a>
    </div>
</form>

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
