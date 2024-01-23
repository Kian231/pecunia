@extends("layout.layout2")

@section("title","Geldwijzer")

@section("content")
    <div class="editcategory">
        <div>
            <h2>Create Saving</h2>
        </div>
        <form action="{{route('Savings.store')}}" method="post">
            @csrf
            <label for="name">Name:</label><br>
            <input type="text" id="name" name="name" value=""><br>
            <label for="budget">Budget:</label><br>
            <input type="text" id="budget" name="budget" value=""><br>
            <input type="submit" value="Create">
        </form>
    </div>
@endsection
