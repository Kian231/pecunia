@extends('layout.layout')

@section('title', 'Registreren')

@section('content')

    <form method="POST" action="/register">
        @csrf
        <div class="registreren">
            <h2>Registreren</h2>
            <p>Vul dit formulier in om een account te maken.</p>

            <label for="name"><b>Naam</b></label>
            <input type="text" name="name" id="name">
            <label for="email"><b>Email</b></label>
            <input type="text" name="email" id="email">
            <label for="psw"><b>Wachtwoord</b></label>
            <input type="password" name="password" id="psw">
            <label for="psw-repeat"><b>Herhaal wachtwoord</b></label>
            <input type="password" name="password_confirmation" id="psw-repeat" verplicht>

            <a href="/dashboard/index">
            <button type="submit" class="registerbtn" >Registreer</button>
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
            <p>Heb je al een account? <a href="/auth/inloggen">Inloggen</a>.</p>
        </div>
    </form>

@endsection
