@extends('layout.layout')

@section('title', 'Registreren')

@section('content')

    <form>
        @csrf
        <div class="registreren" action="{{route('categories.store')}}" method="post">
            <h2>Registreren</h2>
            <p>Vul dit formulier in om een account te maken.</p>
            <hr>

            <label for="email"><b>Email</b></label>
            <input type="text" name="email" id="email" verplicht>

            <label for="psw"><b>Wachtwoord</b></label>
            <input type="password" name="psw" id="psw" verplicht>

            <label for="psw-repeat"><b>Herhaal wachtwoord</b></label>
            <input type="password" name="psw-repeat" id="psw-repeat" verplicht>

            <a href="/dashboard/index">
            <button type="submit" class="registerbtn" >Registreer</button>
            </a>
        </div>

        <div class="container signin">
            <p>Heb je al een account? <a href="/auth/inloggen">Inloggen</a>.</p>
        </div>
    </form>

@endsection
