@extends('layouts.app')

@section('title', 'Detail Laporan')

@section('content')
<h3>{{ $laporan->judul }}</h3>
<p class='text-muted'>
    Pelapor: {{ $laporan->user->name ?? '-' }} | {{ $laporan->tanggal_lapor }} | {{ $laporan->kategori->nama ?? '-' }}
</p>
<p>{{ $laporan->deskripsi }}</p>

@if ($laporan->foto)
    <div class="mb-3">
        <img src="{{ asset('storage/' . $laporan->foto) }}"
             alt="Foto bukti laporan"
             class="img-fluid rounded mb-2"
             style="max-height: 360px;">
        <br>
        <a href="{{ asset('storage/' . $laporan->foto) }}"
           download
           class="btn btn-sm btn-outline-primary">
            Unduh Foto
        </a>
    </div>
@endif

<div class='card mb-3'>
    <div class='card-body'>
        <form method='POST' action='{{ route('pegawai.laporan.status', $laporan) }}' class='row g-2'>
            @csrf
            @method('PATCH')
            <div class='col-auto'>
                <select name='status' class='form-select'>
                    @foreach(['dilaporkan', 'diproses', 'selesai'] as $s)
                        <option value='{{ $s }}' @selected($laporan->status === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class='col-auto'>
                <button class='btn btn-primary'>Ubah Status</button>
            </div>
        </form>
    </div>
</div>

<h5>Tanggapan</h5>
@forelse($laporan->tanggapans as $t)
    <div class='card mb-2'>
        <div class='card-body'>
            {{ $t->isi }}<br>
            <small class='text-muted'>{{ $t->user->name ?? '' }} | {{ $t->created_at }}</small>
        </div>
    </div>
@empty
    <p class='text-muted'>Belum ada tanggapan.</p>
@endforelse

<form method='POST' action='{{ route('pegawai.laporan.tanggapan', $laporan) }}' class='mt-3'>
    @csrf
    <textarea name='isi' rows='3' class='form-control mb-2' placeholder='Tulis tanggapan'></textarea>
    <button class='btn btn-success'>Kirim Tanggapan</button>
</form>

<h5 class='mt-4'>Riwayat Status</h5>
<ul>
    @foreach($laporan->riwayatStatuses as $r)
        <li>{{ $r->created_at }}: {{ $r->status_lama ?? '-' }} menjadi {{ $r->status_baru }} ({{ $r->user->name ?? '' }})</li>
    @endforeach
</ul>

<a href='{{ route('pegawai.laporan.index') }}' class='btn btn-secondary'>Kembali</a>
@endsection
