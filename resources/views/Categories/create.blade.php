@extends("layout.layout")

@section("title","Geldwijzer")

@section("content")
    <form action="{{route('Categories.store')}}" method="post">
        @csrf
        <label for="name">Name:</label><br>
        <input type="text" id="name" name="name" value=""><br><br>
        <label for="description">Description:</label><br>
        <input type="text" id="description" name="description"><br><br>
        <input type="submit" value="Create">
    </form>
@endsection
