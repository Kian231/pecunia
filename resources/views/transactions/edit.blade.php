@extends("layout.layout2")

@section("title","Edit Transaction")

@section("content")

    <div class="edit-transaction">
        <h1 class="edit-transaction">Edit Transaction</h1>
        <form action="{{route('transactions.update',['transaction' => $transaction->id])}}" method="post">
            @csrf
            @method("put")
            <label for="name">Name:</label><br>
            <input type="text" id="title" name="title" value="{{$transaction->title}}"><br><br>
            <label for="amount">Amount:</label><br>
            <input class="input" type="number" id="amount" name="amount" step="0.01" value="{{$transaction->amount}}"><br>
            @foreach($categories as $category)
                <input type="radio" id="categories" name="categories" value="{{$category->id}}">
                {{$category-> title}}
            @endforeach
            <br>
            <br>
            <input type="submit" value="Edit">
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
