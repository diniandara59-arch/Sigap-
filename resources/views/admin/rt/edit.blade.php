@extends('layouts.app')
@section('title', 'Edit RT/RW')
@section('content')
<h3>Edit RT/RW</h3>
<form method='POST' action='{{ route('admin.rt.update', $rt) }}'>
    @method('PUT')
    @include('admin.rt._form')
</form>
@endsection
