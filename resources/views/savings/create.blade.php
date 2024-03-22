@extends("layout.layout2")

@section("title","Create Saving")

@section("content")
<br>
    <div class="edit">
            <h1 class="createtitle">Create Saving</h1>
        <form action="{{route('savings.store')}}" method="post">
            @csrf
            <label for="name">Name:</label><br>
            <input type="text" id="title" name="title" value=""><br><br>
            <label for="budget">Description:</label><br>
            <input class="input" id="description" name="description"><br>
            <label for="amount">Amount:</label><br>
            <input class="input" type="number" id="amount" name="amount" pattern="[0-9]*" inputmode="numeric"><br>
            <input type="submit" value="Create">
        </form>
    </div>
    @if($errors->all())
        <div class="errors">
            @foreach($errors->all() as $error)
                <p>{{$error}}</p>
            @endforeach
        </div>
    @endif
@endsection



