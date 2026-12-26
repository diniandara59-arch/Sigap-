@extends('layouts.app')
 fitur-auth

@section('title', 'Edit RT/RW')

@section('content')

<div class="mb-3">
    <h3>Edit RT/RW</h3>
</div>

<form action="{{ route('admin.rt.update', $rt) }}" method="POST">
    @method('PUT')
    @include('admin.rt._form')
</form>

=======
@section('title', 'Edit RT/RW')
@section('content')
<h3>Edit RT/RW</h3>
<form method='POST' action='{{ route('admin.rt.update', $rt) }}'>
    @method('PUT')
    @include('admin.rt._form')
</form>
main
@endsection
