@extends('layout.layout')

@section('title', 'Inloggen')

@section('content')

    <div class="login">
        <h2>Login</h2>
        <label for="name"><b>Name</b></label>
        <input type="text" name="name" id="name">
        <label for="email"><b>Email</b></label>
        <input type="text" name="email" id="email">
        <label for="psw"><b>Password</b></label>
        <input type="password" name="password" id="psw">

        <a href="/dashboard/index">
            <button type="submit" class="registerbtn" >Login</button>
        </a>
        <label>
            <input type="checkbox" checked="checked" name="remember"> Remember me
        </label>
    </div>

@endsection
