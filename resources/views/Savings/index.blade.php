@extends("layout.layout2")

@section("title","Geldwijzer")

@section("content")

    <h1 class="categorytext">Savings</h1>
    <div class="categorytext">

            <a href="/Savings/create">
                <button>Create New Saving</button>
            </a>

        @foreach ($savings as $saving)
            <div class="categorytext">
                {{$saving->title}} {{$saving->description}}
                <button href="/savings{{$saving->id}}/edit">
                    Edit
                </button>
                <form action="/savings{{$saving->id}}" method="post">
                    @csrf
                    @method('delete')
                    <button type="submit">Delete</button>
                </form>
            </div>
    </div>
    @endforeach
@endsection
