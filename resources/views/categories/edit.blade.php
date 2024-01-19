@extends("layout.layout")

@section("title","Geldwijzer")

@section("content")
        <form action="{{route('categories.update',['category' => $category->id])}}" method="post">
        @csrf
        @method("put")
        <label for="name">Name:</label><br>
        <input type="text" id="title" name="title" value="{{$category->title}}"><br><br>
        <br><input type="submit" value="Update">
    </form>
@endsection
