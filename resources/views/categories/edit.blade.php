@extends("layout.layout2")

@section("title","Geldwijzer")

@section("content")
    <div class="edit-category">
        <h1 class="edit-category">Edit Category</h1>
        <form action="{{route('categories.update',['category' => $category->id])}}" method="post">
            @csrf
            @method("put")
            <label for="name">Name:</label><br>
            <input type="text" id="title" name="title" value="{{$category->title}}"><br><br>
            <br><input type="submit" value="Update">
        </form>
    </div>
@endsection
