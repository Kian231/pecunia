@extends("layout.layout")

@section("title","Geldwijzer")

@section("content")
    <br>
    <h1 class="categorytext">Categorieën</h1>
    <div class="categorytext">
        <button>
            <a href="/categories/create">create</a>
        </button>
    </div>
    <br><br>
    <div>
        @foreach ($categories as $category)
            <div class="categorytext">
                {{$category->title}}
                <button href="/categories/{{$category->id}}/edit">
                    Edit
                </button>
                <form action="/categories/{{$category->id}}" method="post">
                    @csrf
                    @method('delete')
                    <button type="submit">Delete</button>
                </form>
            </div>
    </div>
    @endforeach
@endsection
