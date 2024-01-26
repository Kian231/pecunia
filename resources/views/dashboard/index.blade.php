@extends('layout.layout2')

@section('title', 'Inloggen')

@section('content')

    <div class="login-name">
        @auth
            Ingelogd als {{ auth()->user()->name }}
        @endauth
    </div>

@endsection
