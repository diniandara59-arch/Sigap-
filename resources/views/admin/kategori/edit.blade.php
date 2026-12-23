@extends('layouts.app')
@section('title', 'Edit Kategori')
@section('content')
<h3>Edit Kategori</h3>
<form method='POST' action='{{ route('admin.kategori.update', $kategori) }}'>
    @method('PUT')
    @include('admin.kategori._form')
</form>
@endsection
