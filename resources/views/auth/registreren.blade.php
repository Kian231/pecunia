@extends('layout.layout')

@section('title', 'Registreren')

@section('content')

    @if($errors->all())
       <div class="errors">
           @foreach($errors->all() as $error)
               <p>{{$error}}</p>
           @endforeach
       </div>
    @endif

    <form method="POST" action="/register">
        @csrf
        <div class="registreren">
            <h2>Registreren</h2>
            <p>Vul dit formulier in om een account te maken.</p>
            <hr>
            <label for="name"><b>Naam</b></label>
            <br>
            <input type="text" name="name" id="name">
            <br>
            <label for="email"><b>Email</b></label>
            <br>
            <input type="text" name="email" id="email">
            <br>
            <label for="psw"><b>Wachtwoord</b></label>
            <br>
            <input type="password" name="password" id="psw">
            <br>
            <label for="psw-repeat"><b>Herhaal wachtwoord</b></label>
            <br>
            <input type="password" name="password_confirmation" id="psw-repeat" verplicht>

            <a href="/dashboard/index">
            <button type="submit" class="registerbtn" >Registreer</button>
            </a>
        </div>

        <div class="container signin">
            <p>Heb je al een account? <a href="/auth/inloggen">Inloggen</a>.</p>
        </div>
    </form>

@endsection
