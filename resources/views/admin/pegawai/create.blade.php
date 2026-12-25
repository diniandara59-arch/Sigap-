@extends('layouts.app')
@section('title', 'Tambah Pegawai')
@section('content')
<h3>Tambah Akun Pegawai</h3>
<form method='POST' action='{{ route('admin.pegawai.store') }}'>
    @include('admin.pegawai._form')
</form>
@endsection
