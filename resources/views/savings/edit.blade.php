@extends("layout.layout2")

@section("title","Geldwijzer")

@section("content")

    <div class="edit-transaction">
        <h1 class="edit-transaction">Edit Category</h1>
        <form action="{{route('savings.update',['saving' => $saving->id])}}" method="post">
            @csrf
            @method("put")
            <label for="name">Name:</label><br>
            <input type="text" id="title" name="title" value="{{$saving->title}}"><br><br>
            <label for="amount">Amount:</label><br>
            <input type="text" id="amount" name="amount" value="{{$saving->amount}}"><br>
            <br><input type="submit" value="Update">
        </form>
    </div>

@endsection
