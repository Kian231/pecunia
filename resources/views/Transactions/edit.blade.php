@extends("layout.layout2")

@section("title","Geldwijzer")

@section("content")

    <div class="edit-transaction">
        <h1>Edit Category</h1>
        <form action="{{route('Transactions.update',['transaction' => $transaction->id])}}" method="post">
            @csrf
            @method("put")
            <label for="name">Name:</label><br>
            <input type="text" id="title" name="title" value="{{$transaction->title}}"><br><br>
            <br><input type="submit" value="Update">
        </form>
    </div>

@endsection
