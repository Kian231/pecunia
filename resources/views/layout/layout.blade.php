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
        <div class="sitename">
            <a class="geldwijzer" href="/auth"><h1>Geldwijzer</h1></a>
        </div>
    </header>
    <div class="nav-buttons">
        <a href="/login" class="custom-button">Login</a>
        <a href="/register" class="custom-button">Register</a>
    </div>
</div>
@yield('content')
</body>
</html>
