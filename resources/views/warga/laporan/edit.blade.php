@extends('layouts.app')
@section('title', 'Edit Laporan')
@section('content')
<h3>Edit Laporan</h3>
<form method='POST' action='{{ route('warga.laporan.update', $laporan) }}' enctype='multipart/form-data'>
    @method('PUT')
    @include('warga.laporan._form')
</form>
@endsection
