@extends("layout.layout")

@section("title","Geldwijzer")

@section("content")

<a class="custom-button" href="/Savings/create">New Saving</a>
    <div>
        @foreach ($savings as $saving)
            <div class="categorytext">
                {{$saving->title}}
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
