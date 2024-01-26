@extends('layout.layout2')

@section('title', 'Inloggen')

@section('content')

    <div class="login-name">
        @auth
            Logged in as: {{ auth()->user()->name }}
        @endauth
    </div>

@endsection
