@extends("layout.layout2")

@section("title","Create Category")

@section("content")
    <div class="edit">
        <div>
            <h1 class="new-category">New Category</h1>
        </div>
        <form action="{{route('categories.store')}}" method="post">
            @csrf
            <label for="name">Name:</label><br>
            <input type="text" id="title" name="title" value=""><br><br>
            <input type="submit" value="Create">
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
