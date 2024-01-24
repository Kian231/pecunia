@extends("layout.layout2")

@section("title","Geldwijzer")

@section("content")

    <h1 class="transaction-text">Transactions</h1>
    <div class="transaction-text">
        <button>
            <a href="/transactions/create">create</a>
        </button>
    </div>
    <br><br>
    <div>
        @foreach ($transactions as $transaction)
            <div class="transaction-text">
                {{$transaction->title}}
                <br>
                {{$transaction->amount}}

                <a href="/transactions/{{$transaction->id}}/edit">
                    <button>Edit</button>
                </a>
                <form action="/transaction/{{$transaction->id}}"method="post">
                    @csrf
                    @method('delete')
                    <button type="submit">Delete</button>
                </form>
            </div>
    </div>
    @endforeach

@endsection
