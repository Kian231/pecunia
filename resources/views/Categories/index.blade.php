@extends("layout.layout")

@section("title","Geldwijzer")

@section("content")

    @foreach($categories as $category)
        {{$category->id}}  {{$category->title}}
    @endforeach
@endsection
