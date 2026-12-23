@extends('layouts.app')
@section('title', 'Kategori')
@section('content')
<div class='d-flex justify-content-between mb-3'>
    <h3>Kategori Isu</h3>
    <a href='{{ route('admin.kategori.create') }}' class='btn btn-primary'>Tambah</a>
</div>
<table class='table table-bordered bg-white'>
    <thead><tr><th>Nama</th><th>Deskripsi</th><th width='160'>Aksi</th></tr></thead>
    <tbody>
    @foreach($kategoris as $k)
        <tr>
            <td>{{ $k->nama }}</td>
            <td>{{ $k->deskripsi }}</td>
            <td>
                <a href='{{ route('admin.kategori.edit', $k) }}' class='btn btn-sm btn-warning'>Edit</a>
                <form method='POST' action='{{ route('admin.kategori.destroy', $k) }}' class='d-inline' data-confirm='Hapus kategori ini?'>
                    @csrf @method('DELETE')
                    <button class='btn btn-sm btn-danger'>Hapus</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
@endsection
