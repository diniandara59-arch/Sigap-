@extends('layouts.app')
fitur-auth

@section('title', 'RT/RW')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h3>Data RT/RW</h3>
    <a href="{{ route('admin.rt.create') }}" class="btn btn-primary">Tambah</a>
</div>

<table class="table table-bordered bg-white">
    <thead>
        <tr>
            <th>RW</th>
            <th>RT</th>
            <th width="160">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($rts as $r)
            <tr>
                <td>{{ $r->nama_rw }}</td>
                <td>{{ $r->nama_rt }}</td>
                <td>
                    <a href="{{ route('admin.rt.edit', $r) }}" class="btn btn-sm btn-warning">Edit</a>

                    <form method="POST" action="{{ route('admin.rt.destroy', $r) }}" class="d-inline" data-confirm="Hapus RT/RW ini?">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

=======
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
main
@endsection
