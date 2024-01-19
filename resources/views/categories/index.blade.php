@extends("layout.layout")

@section("title","Geldwijzer")

@section("content")
    <div class="categorytext">
        <div class="editcategory">
        @foreach ($categories as $category)
            {{$category->title}}
            <a href="/categories/{{$category->id}}/edit">
                Edit</a>
            <form action="/categories/{{$category->id}}" method="post">
                @csrf
                @method('delete')
                <button type="submit">Delete</button>
            </form>
        </div>
        @endforeach
    </div>
@endsection
