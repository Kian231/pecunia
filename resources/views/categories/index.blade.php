@extends("layout.layout2")

@section("title","Geldwijzer")

@section("content")
    <h1 class="category-text">Categories</h1>
    <div class="category-text">
        <button>
            <a class="create-btn" href="/categories/create">create</a>
        </button>
    </div>
    <br><br>
    <div>
        @foreach ($categories as $category)
            <div class="category-text">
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
