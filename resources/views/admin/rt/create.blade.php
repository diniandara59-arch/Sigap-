@extends('layouts.app')
fitur-auth

@section('title', 'Tambah RT/RW')

@section('content')

<div class="mb-3">
    <h3>Tambah RT/RW</h3>
</div>

<form action="{{ route('admin.rt.store') }}" method="POST">
    @include('admin.rt._form')
</form>

=======
@section('title', 'Tambah RT/RW')
@section('content')
<h3>Tambah RT/RW</h3>
<form method='POST' action='{{ route('admin.rt.store') }}'>
    @include('admin.rt._form')
</form>
main
@endsection
