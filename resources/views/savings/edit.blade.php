@extends("layout.layout2")

@section("title","Edit Saving")

@section("content")

    <div class="edit-transaction">
        <h1 class="edit-transaction">Edit Saving</h1>
        <form action="{{route('savings.update',['saving' => $saving->id])}}" method="post">
            @csrf
            @method("put")
            <label for="name">Name:</label><br>
            <input type="text" id="title" name="title" value="{{$saving->title}}"><br><br>
            <label for="amount">Budget:</label><br>
            <input class="input" type="number" id="description" name="description" pattern="[0-9]*" inputmode="numeric" value="{{$saving->description}}"><br>
            <br><input type="submit" value="Update">
        </form>

    </div>

@endsection

