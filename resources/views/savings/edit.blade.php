@extends("layout.layout2")

@section("title","Edit Saving")

@section("content")

    <div class="edit-transaction">
        <h1 class="edit-transaction">Edit Saving</h1>
        <form action="{{route('savings.update',['saving' => $saving->id])}}" method="post">
            @csrf
            @method("put")
            <label for="name">Name:</label><br>
            <input type="text" id="title" name="title" value="{{$saving->title}}"><br>
            <label for="description" id="description" name="description">Description:</label><br>
            <input type="text" id="description" name="description" value="{{$saving->description}}"><br>
            <label for="amount">Budget:</label><br>
            <input class="input" type="number" id="amount" name="amount" step="0.01" value="{{$saving->amount}}"><br>
            <br><input type="submit" value="Update">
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

