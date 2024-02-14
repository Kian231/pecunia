<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<div class="navbar">
    <header class="logo">
        <a class="geldwijzer" href="/dashboard"><h1>Geldwijzer</h1></a>
    </header>
        <div class="nav-buttons" id="navbar-responsive">
            <div class="dropdown-ls">
            <button><img src="/plaatjes/hamburger.svg" alt="menu"></button>
        </div>
        <div class="dropdown">
            <a href="/dashboard" class="custom-button">Dashboard</a>
            <a href="/savings" class="custom-button">Savings</a>
            <a href="/categories" class="custom-button">Categories</a>
            <a href="/transactions" class="custom-button">Transactions</a>
        </div>
    <div>
                <h2 class="login-name">
                    @auth
                        {{ auth()->user()->name }}
                    @endauth
                </h2>
            </div>
            <form METHOD="POST" action="{{route("logout")}}">
                @csrf
            <button class="custom-button">Logout</button>
            </form>
                <img class="help-btn" id="help-icn" src="/plaatjes/icons8-question-mark-50%20(1).png" alt="help-icn">
        </div>
    <div class="nav-buttons" id="nav-non-responsive">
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
            <img class="help-btn" id="help-icn" src="/plaatjes/icons8-question-mark-50%20(1).png" alt="help-icn">
    </div>
</div>

@yield('content')

<div id="popup" class="subforums">
    <h2>Help</h2>
    <p>
        On this website you can keep track of your money matters.
        You can look in the dashboard for what has happened to your money and that can be filtered by year and month.
        In the savings you can create savings and enter the amount.
        When you make a transaction, the balance is deducted from the savings and calculated.
        Next to savings you can go to categories and create categories.
        You can add these categories to a transaction to see what you are spending the money on.
        You can also see your name and log out.
    </p>
</div>

</body>
</html>
