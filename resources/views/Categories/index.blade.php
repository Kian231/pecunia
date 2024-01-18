@extends("layout.layout")

@section("title","Geldwijzer")

@section("content")
dksjlfjkl
    @foreach($categories as $category)
        {{$category->id}}  {{$category->title}}
    @endforeach
@endsection
