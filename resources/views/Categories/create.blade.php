@extends("layout.layout")

@section("title","Geldwijzer")

@section("content")
    <div class="categorytext">
        <div>
            <h2>Categorie Maken</h2>
        </div>
        <form action="{{route('Categories.store')}}" method="post">
            @csrf
            <label for="name">Naam:</label><br>
            <input type="text" id="name" name="name" value=""><br><br>
            <input type="submit" value="Create">
        </form>
    </div>
@endsection
