@extends("layout.layout2")

@section("title","Edit Transaction")

@section("content")

    <script>
        function changeSelected(){
            let id = document.querySelector("input[type='radio']:checked")
            localStorage.setItem("selected", id.id)
        }
        document.addEventListener('DOMContentLoaded', (e) => {
            let input = document.getElementById(localStorage.getItem("selected"))
            input.checked = true;
        })
    </script>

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
                <input onclick="javascript:changeSelected()" type="radio" id="{{$category->title}}" name="categories" value="{{$category->id}}">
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
