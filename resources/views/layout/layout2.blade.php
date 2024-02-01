<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>
    @vite('resources/css/app.css')
</head>
<body>

<div class="navbar">
    <header class="logo">
        <a class="geldwijzer" href="/dashboard"><h1>Geldwijzer</h1></a>
    </header>
        <div class="nav-buttons">
            <a href="/dashboard" class="custom-button">Dashboard</a>
            <a href="/savings" class="custom-button">Savings</a>
            <a href="/categories" class="custom-button">Categories</a>
            <a href="/transactions" class="custom-button">Transactions</a>
            <h2 class="login-name">
                @auth
                    Logged in as: {{ auth()->user()->name }}
                @endauth
            </h2>
            <form METHOD="POST" action="{{route("logout")}}">
                @csrf
            <button class="custom-button">Logout</button>
            </form>
        </div>
</div>

@yield('content')
</body>
</html>
