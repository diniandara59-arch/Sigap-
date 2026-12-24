@extends('layouts.app')
@section('title', 'Tambah RT/RW')
@section('content')
<h3>Tambah RT/RW</h3>
<form method='POST' action='{{ route('admin.rt.store') }}'>
    @include('admin.rt._form')
</form>
@endsection
