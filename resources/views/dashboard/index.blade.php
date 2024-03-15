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
                <label for="month">Year month:</label>
                <select>
                    @foreach($months as $month)
                        <option>{{$month}}</option>
                    @endforeach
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
            <div class="center2">
                <h3>
                   Total   | € {{collect($transactions)->sum('amount')}}
                </h3>
            </div>
            <br>
            @foreach($transactions as $transaction)
                <div>
                    <p class="center2">€ {{$transaction->amount}}</p>
                </div>
            @endforeach
        </div>
    </div>
@endsection
