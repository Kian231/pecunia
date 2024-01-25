@extends("layout.layout2")

@section("title","Geldwijzer")

@section("content")
    <div class="edit-category">
        <div>
            <h1 class="new-category">New Category</h1>
        </div>
        <form action="{{route('categories.store')}}" method="post">
            @csrf
            <label for="name">Name:</label><br>
            <input type="text" id="name" name="name" value=""><br><br>
            <input type="submit" value="Create">
        </form>
    </div>
@endsection
