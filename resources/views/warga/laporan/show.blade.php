@extends('layouts.app')
@section('title', 'Detail Laporan')
@section('content')
<h3>{{ $laporan->judul }}</h3>
<p class='text-muted'>
    {{ $laporan->tanggal_lapor }} |
    {{ $laporan->kategori->nama ?? '-' }} |
    {{ $laporan->rt->nama_rw ?? '-' }} / {{ $laporan->rt->nama_rt ?? '-' }} |
    Status: <strong>{{ $laporan->status }}</strong>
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

@if($laporan->status === 'dilaporkan')
    <a href='{{ route('warga.laporan.edit', $laporan) }}' class='btn btn-warning'>Edit</a>
        <form method='POST' action='{{ route('warga.laporan.destroy', $laporan) }}' class='d-inline' data-confirm='Hapus laporan ini?'>
        @csrf
        @method('DELETE')
        <button class='btn btn-danger'>Hapus</button>
    </form>
@endif

<h5 class='mt-4'>Tanggapan</h5>
@forelse($laporan->tanggapans as $t)
    <div class='card mb-2'>
        <div class='card-body'>
            {{ $t->isi }}<br>
            <small class='text-muted'>{{ $t->user->name ?? '' }}</small>
        </div>
    </div>
@empty
    <p class='text-muted'>Belum ada tanggapan.</p>
@endforelse

<h5 class='mt-4'>Riwayat Status</h5>
<ul>
    @foreach($laporan->riwayatStatuses as $r)
        <li>{{ $r->created_at }}: {{ $r->status_lama ?? '-' }} menjadi {{ $r->status_baru }}</li>
    @endforeach
</ul>
<a href='{{ route('warga.laporan.index') }}' class='btn btn-secondary'>Kembali</a>
@endsection
