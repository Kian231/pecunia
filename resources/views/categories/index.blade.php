@extends("layout.layout2")

@section("title","Geldwijzer")

@section("content")

    <div>
        <div class="title-create">
            <h1 class="category-text">Categories</h1>
            <br>
            <a href="/categories/create" class="title-index">
                <button>Create New Category</button>
            </a><br>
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
