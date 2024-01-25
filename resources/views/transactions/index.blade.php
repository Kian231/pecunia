@extends("layout.layout2")

@section("title","Geldwijzer")

@section("content")

    <h1 class="transaction-text">Transactions</h1>
    <div class="transaction-text">
        <button>
            <a href="/transactions/create" class="create-btn">create</a>
        </button>
    </div>
    <br>
    <div>
        @foreach ($transactions as $transaction)
            <div class="transaction-text">
                <p>ID = {{$transaction->title}}</p>
                <p>Amount = {{$transaction->amount}}</p>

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
