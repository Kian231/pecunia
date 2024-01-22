@extends("layout.layout")

@section("title","Geldwijzer")

@section("content")
    <br>
    <h1 class="categorytext">Categories</h1>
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

                <a href="/categories/{{$category->id}}/edit"><button>
                        Edit</button>
                </a>
                <form action="/categories/{{$category->id}}" method="post">
                    @csrf
                    @method('delete')
                    <button type="submit">Delete</button>
                </form>
            </div>
    </div>
    @endforeach
@endsection
