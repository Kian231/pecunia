@extends("layout.layout2")

@section("title","Geldwijzer")

@section("content")

    <div class="edit">
        <div>
            <h2>Create Saving</h2>
        </div>
        <form action="{{route('savings.store')}}" method="post">
            @csrf
            <label for="name">Name:</label><br>
            <input type="text" id="title" name="title" value=""><br>
            <label for="budget">Budget:</label><br>
            <input class="input" type="number" id="description" name="description" pattern="[0-9]*" inputmode="numeric"><br>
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



