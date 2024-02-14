@extends('layout.layout2')

@section('title', 'Inloggen')

@section('content')

    <div>
        <form>
            <div>
                <label for="month">Year:</label>
                <select>
                </select>
            </div>
            <br>
            <div>
                <label for="year">Month:</label>
                <select id="year" onchange="this.form.submit()">
                </select>
            </div>
        </form>
    </div>
@endsection
