@extends('layouts.app')
@section('title', 'Edit Pegawai')
@section('content')
<h3>Edit Akun Pegawai</h3>
<form method='POST' action='{{ route('admin.pegawai.update', $pegawai) }}'>
    @method('PUT')
    @include('admin.pegawai._form')
</form>
@endsection
