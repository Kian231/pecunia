@extends("layout.layout")

@section("title","Geldwijzer")

@section("content")

    @foreach($Categories as $Category)
{{$Category->id}} | {{$Category->title}}
    @endforeach
@endsection
