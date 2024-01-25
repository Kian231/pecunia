@extends("layout.layout2")

@section("title","Geldwijzer")

@section("content")

    <h1 class="category-text">Savings</h1>
    <div class="category-text">
        <div><br>
            <a href="/savings/create">
                <button>Create New Saving</button>
            </a><br><br>
            @foreach ($savings as $saving)
                <div class="category-text">
                    {{$saving->title}} {{$saving->description}}
                    <a href="/savings{{$saving->id}}/edit">
                        <button>Edit</button>
                    </a>
                    <form action="/savings{{$saving->id}}" method="post">
                        @csrf
                        @method('delete')
                        <button type="submit">Delete</button>
                    </form>
                </div>
        </div>
    </div>
            @endforeach

@endsection
