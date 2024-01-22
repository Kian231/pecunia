@extends('layout.layout')

@section('title', 'Registreren')

@section('content')

    <form method="POST" action="/register">
        @csrf
        <div class="registreren">
            <h2>Register</h2>
            <p>Fill out this form to create an account.</p>
            <label for="name"><b>Full Name</b></label>
            <input type="text" name="name" id="name">
            <label for="email"><b>Email</b></label>
            <input type="text" name="email" id="email">
            <label for="psw"><b>Password</b></label>
            <input type="password" name="password" id="psw">
            <label for="psw-repeat"><b>Confirm Password</b></label>
            <input type="password" name="password_confirmation" id="psw-repeat" verplicht>

            <a href="/dashboard/index">
            <button type="submit" class="registerbtn" >Register</button>
            </a>
        </div>
            @if($errors->all())
                <div class="errors">
                    @foreach($errors->all() as $error)
                        <p>{{$error}}</p>
                    @endforeach
                </div>
            @endif
        <div class="container signin">
            <p>Already have a account? <a href="/inloggen">Login</a>.</p>
        </div>
    </form>

@endsection
