@extends('layouts.app')
@section('title', 'Buat Laporan')
@section('content')
<h3>Buat Laporan</h3>
<form method='POST' action='{{ route('warga.laporan.store') }}' enctype='multipart/form-data'>
    @include('warga.laporan._form')
</form>
@endsection
@extends('layouts.app')
@section('title', 'Tambah RT/RW')
@section('content')
<h3>Tambah RT/RW</h3>
<form method='POST' action='{{ route('admin.rt.store') }}'>
    @include('admin.rt._form')
</form>
@endsection
