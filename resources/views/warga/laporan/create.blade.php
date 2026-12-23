@extends('layouts.app')
@section('title', 'Buat Laporan')
@section('content')
<h3>Buat Laporan</h3>
<form method='POST' action='{{ route('warga.laporan.store') }}' enctype='multipart/form-data'>
    @include('warga.laporan._form')
</form>
@endsection
