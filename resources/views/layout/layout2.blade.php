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
                    {{ auth()->user()->name }}
                @endauth
            </h2>
            <form METHOD="POST" action="{{route("logout")}}">
                @csrf
            <button class="custom-button">Logout</button>
            </form>
        </div>
</div>

<div id="yourUlId" class="subforums" style="display: none; overflow-x: visible; overflow-y: visible; ">
    <p>
        In deze website kunt u uw geldzaken bijhouden.
        U kunt in de dashboard kijken voor wat er is gebeurd met uw geld en dat kan gefilterd worden op jaar en maand.
        In de savings kunt u savings maken en het bedrag invoeren.
        Als u een transactie maakt gaat het gald van de saving af en word dat berekent.
        Naast het kopje savings kunt u naar categories en kunt u categorieën aanmaken.
        Die categorieën kunt u toevoegen aan een transactie om te zien waaraan u het geld uitgeeft.
    </p>
    <img  id="help-icn" src="/plaatjes/vraagteken.webp" alt="help-icn">
</div>

<script>
    var yourUl = document.getElementById("yourUlId");
    yourUl.style.display = yourUl.style.display === 'none' ? '' : 'none';
</script>

@yield('content')
</body>
</html>
