@extends("layout.layout2")

@section("title","Create Transaction")

@section("content")

    <div class="edit-transaction">
        <div>
            <h2 class="new-transaction">New Transaction</h2>
        </div>
        <form action="{{route('transactions.store')}}" method="post">
            @csrf
            <label for="name">Name:</label><br>
            <input type="text" id="title" name="title" value=""><br>
            <label for="amount">Cost:</label><br>
            <input class="input" type="number" id="amount" name="amount" step="0.01">
            <br>
            @foreach($categories as $category)
                <input type="radio" id="categories" name="categories" value="{{$category->id}}">
                {{$category-> title}}
            @endforeach
            <br>
            <br>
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
