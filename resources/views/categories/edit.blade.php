@extends("layout.layout2")

@section("title","Edit Category")

@section("content")
    <div class="edit">
        <h1 class="edit">Edit Category</h1>
        <form action="{{route('categories.update',['category' => $category->id])}}" method="post">
            @csrf
            @method("put")
            <label for="name">Name:</label><br>
            <input type="text" id="title" name="title" value="{{$category->title}}"><br><br>
            <br><input type="submit" value="Update">
        </form>
    </div>
    @if($errors->all())
        <div class="errors">
            @foreach($errors->all() as $error)
                <p>{{$error}}</p>
            @endforeach
        </div>
    @endif
@endsection
