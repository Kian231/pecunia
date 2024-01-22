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

        <a href="/dashboard">
            <button type="submit" class="registerbtn" >Login</button>
        </a>
        <label>
            <input type="checkbox" checked="checked" name="remember"> Remember me
        </label>
        @if($errors->all())
            <div class="errors">
                @foreach($errors->all() as $error)
                    <p>{{$error}}</p>
                @endforeach
            </div>
        @endif
    </form>

@endsection
