@extends('layouts.app')

@section('title', 'Edit RT/RW')

@section('content')

<div class="mb-3">
    <h3>Edit RT/RW</h3>
</div>

<form action="{{ route('admin.rt.update', $rt) }}" method="POST">
    @method('PUT')
    @include('admin.rt._form')
</form>

@endsection
