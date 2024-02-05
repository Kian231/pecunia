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

        @foreach ($transactions as $transaction)
            <div class="category-text">
                <p>{{$transaction->title}}</p>
                @if($transaction->category)
                    {{$transaction->category->title}}
                @else
                    No category
                @endif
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
