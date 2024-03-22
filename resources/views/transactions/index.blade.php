@extends("layout.layout2")

@section("title","Transactions")

@section("content")
        <br>
    <div>
        <div class="title-create">
            <h1 class="category-text">Transactions</h1>

            <a href="/transactions/create" class="title-index">
                <button>Create New Transaction</button>
            </a>
        </div>
                <div class="transactions-columns">
                    @foreach ($transactions as $transaction)
            <div class="category-text">
                <div class="transactions-btnspace">
                    {{$transaction->title}} | € {{ number_format($transaction->amount, 2, ',', '.') }}
                </div>
                @if($transaction->category_title == -1) {{$transaction->category->title}}@endif
                <a href="/transactions/{{$transaction->id}}/edit">
                    <button>Edit</button>
                </a>
                <form action="/transactions/{{$transaction->id}}" method="post">
                    @csrf
                    @method('delete')
                    <button type="submit">Delete</button>
                </form>
            </div>
    </div>
    @endforeach

@endsection
