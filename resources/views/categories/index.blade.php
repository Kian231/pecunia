@extends("layout.layout2")

@section("title","Geldwijzer")

@section("content")
    <h1 class="category-text">Categories</h1>
    <div class="category-text">
        <a href="/categories/create" class="title-index">
            <button>Create new category</button>
        </a>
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
