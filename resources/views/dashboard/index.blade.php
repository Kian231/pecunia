@extends('layout.layout2')

@section('title', 'Inloggen')

@section('content')
<br><br>
    <div>
        <form class="center">
            <h1>Sort</h1>
            <div class="margin">
                <label for="month">Year:</label>
                <select>
                </select>
            </div>
            <div>
                <label for="year">Month:</label>
                <select id="year" onchange="this.form.submit()">
                </select>
            </div>
        </form>
    </div>

    <div class="center">
        <h1>Current Balance:</h1>
    </div>
@endsection
