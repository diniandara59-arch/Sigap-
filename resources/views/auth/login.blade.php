@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class='row justify-content-center'>
    <div class='col-md-5'>
        <div class='card'>
            <div class='card-body'>
                <h3 class='mb-3'>Masuk</h3>
                <form method='POST' action='{{ route('login') }}'>
                    @csrf
                    <div class='mb-3'>
                        <label for='email' class='form-label'>Email</label>
                        <input type='email' id='email' name='email' class='form-control' value='{{ old('email') }}' autocomplete='username' required autofocus>
                    </div>
                    <div class='mb-3'>
                        <label for='password' class='form-label'>Password</label>
                        <input type='password' id='password' name='password' class='form-control' autocomplete='current-password' required>
                    </div>
                    <button class='btn btn-primary w-100'>Masuk</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
