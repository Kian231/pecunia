@extends('layout.layout2')

@section('title', 'Inloggen')

@section('content')
    <br><br>
    <div>
        <form class="center">
            <div>
                <h1>Sort</h1>
            </div>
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
    <div style="color: black;">
        <div class="center">
            <h1>Current Balance:</h1>
        </div>
        <div>
            <br>
            @foreach($transactions as $transaction)
                <div>
                    <h3 class="center2">€ {{$transaction->amount}}</h3>
                </div>
            @endforeach
            <div class="center2">
                <h3>
                   Total   | € {{collect($transactions)->sum('amount')}}
                </h3>
            </div>
        </div>
    </div>
@endsection
