@extends('layouts.app')
@section('title', 'Pegawai')
@section('content')
<div class='d-flex justify-content-between mb-3'>
    <h3>Akun Pegawai</h3>
    <a href='{{ route('admin.pegawai.create') }}' class='btn btn-primary'>Tambah</a>
</div>
<table class='table table-bordered bg-white'>
    <thead><tr><th>Nama</th><th>Email</th><th>No HP</th><th width='160'>Aksi</th></tr></thead>
    <tbody>
    @forelse($pegawais as $p)
        <tr>
            <td>{{ $p->name }}</td>
            <td>{{ $p->email }}</td>
            <td>{{ $p->no_hp }}</td>
            <td>
                <a href='{{ route('admin.pegawai.edit', $p) }}' class='btn btn-sm btn-warning'>Edit</a>
                <form method='POST' action='{{ route('admin.pegawai.destroy', $p) }}' class='d-inline' data-confirm='Hapus akun pegawai ini?'>
                    @csrf @method('DELETE')
                    <button class='btn btn-sm btn-danger'>Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan='4' class='text-center text-muted'>Belum ada akun pegawai.</td></tr>
    @endforelse
    </tbody>
</table>
@endsection
