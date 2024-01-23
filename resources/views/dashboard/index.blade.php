@extends('layout.layout2')

@section('title', 'Inloggen')

@section('content')

@auth
    Ingelogd als {{ auth()->user()->name }}
@endauth

@endsection
