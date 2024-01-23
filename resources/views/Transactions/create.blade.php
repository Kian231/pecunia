@extends("layout.layout2")

@section("title","Geldwijzer")

@section("content")

    <div class="edit-transaction">
        <div>
            <h2 class="new-transaction">New Transaction</h2>
        </div>
        <form action="{{route('Transactions.store')}}" method="post">
            @csrf
            <label for="name">Name:</label><br>
            <input type="text" id="name" name="name" value=""><br>
            <label for="Cost">Cost:</label><br>
            <input type="text" id="cost" name="cost" value=""><br>
            <input type="submit" value="Create">
        </form>
    </div>

@endsection
