@extends("layout.layout2")

@section("title","Geldwijzer")

@section("content")

    <div class="edit-transaction">
        <h1 class="edit-transaction">Edit Category</h1>
        <form action="{{route('transactions.update',['transaction' => $transaction->id])}}" method="post">
            @csrf
            @method("put")
            <label for="name">Name:</label><br>
            <input type="text" id="title" name="title" value="{{$transaction->title}}"><br><br>
            <label for="amount">Amount:</label><br>
            <input class="input" type="number" id="amount" name="amount" pattern="[0-9]*" inputmode="numeric" value="{{$transaction->amount}}"><br>
            <br><input type="submit" value="Update">
        </form>
    </div>

@endsection
