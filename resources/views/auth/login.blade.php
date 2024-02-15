@extends('layout.layout')

@section('title', 'Inloggen')

@section('content')

    <form action="" method="post" class="login">
        @csrf
        <h2>Login</h2>
        <label for="email"><b>Email</b></label>
        <input type="text" name="email" id="email">
        <label for="psw"><b>Password</b></label>
        <input type="password" name="password" id="psw">
        <label>
            <input type="checkbox" name="remember"> Remember me
        </label><br>
        <a href="/dashboard">
            <button type="submit" class="registerbtn" >Login</button>
        </a>
        @if($errors->all())
            <div class="errors">
                @foreach($errors->all() as $error)
                    <p>{{$error}}</p>
                @endforeach
            </div>
        @endif
        <div class="container signin">
            <p>Don't have an acccount yet? <a href="/register">Register</a>.</p>
        </div>
    </form>

@endsection
