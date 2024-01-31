@extends("layout.layout2")

@section("title","Geldwijzer")

@section("content")

    <div>
        <div class="title-create">
            <h1 class="category-text">Transactions</h1>
            <br>
            <a href="/transactions/create" class="title-index">
                <button>Create New Transaction</button>
            </a><br>
        </div>

    <div>
        @foreach ($transactions as $transaction)
            <div class="transaction-text">
                {{$transaction->title}} {{$transaction->description}}
                <a href="/transactions/{{$transaction->id}}/edit">
                    <button>Edit</button>
                </a>
                <br>
                <form action="/transactions/{{$transaction->id}}" method="post">
                    @csrf
                    @method('delete')
                    <button type="submit">Delete</button>
                </form>
            </div>
    </div>
    @endforeach

@endsection
