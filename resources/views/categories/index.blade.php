@extends("layout.layout2")

@section("title","Geldwijzer")

@section("content")
        <br>
    <div>
        <div class="title-create">
            <h1 class="category-text">Categories</h1>

            <a href="/categories/create" class="title-index">
                <button>Create New Category</button>
            </a>
        </div>
    <div>
            <div class="categories-columns">
                @foreach ($categories as $category)
            <div class="category-text">
                <div class="categories-btnspace">
                    {{$category->title}}
                </div>
                <a href="/categories/{{$category->id}}/edit">
                    <button>Edit</button>
                </a>
                <form action="/categories/{{$category->id}}" method="post">
                    @csrf
                    @method('delete')
                    <button type="submit">Delete</button>
                </form>
                </div>
            </div>
    </div>
    @endforeach
@endsection
