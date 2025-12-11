@extends('templates.admin')

@section('content')
     <div class="container">
        @if (Session::get('success'))
            <div class="alert alert-succes alert-dismissible fade show alert-top-right" role="alert">
                {{ Session::get('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Class"></button>
            </div>
        @endif
        <h4>Selamat Datang, {{ Auth::user()->name }}</h4>
    </div>
@endsection
