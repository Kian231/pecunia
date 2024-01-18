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
        <h1>Geldwijzer</h1>
    </header>
    <div class="nav-buttons">
        <button
        <a href="/resources/views/auth/registreren.blade.php" class="custom-button">Inloggen</a></button>
        <button
        <a href="/resources/views/auth/registreren.blade.php" class="custom-button">Registreren</a></button>
    </div>
</div>
@yield('content')
</body>
</html>
