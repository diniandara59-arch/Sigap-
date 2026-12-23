@extends('layouts.app')
@section('title', 'Tambah Kategori')
@section('content')
<h3>Tambah Kategori</h3>
<form method='POST' action='{{ route('admin.kategori.store') }}'>
    @include('admin.kategori._form')
</form>
@endsection
