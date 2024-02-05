@extends("layout.layout2")

@section("title","Geldwijzer")

@section("content")

    <div>
        <div class="title-create">
            <h1 class="category-text">Savings</h1>
            <br>
            <a href="/savings/create" class="title-index">
                <button>Create New Saving</button>
            </a><br>
        </div>

        @foreach ($savings as $saving)
            <div class="category-text">
                <div>
                    <div class="saving-columns">
                        {{$saving->title}} | € {{$saving->description}}
                        <div>
                            <a href="/savings/{{$saving->id}}/edit">
                                <button>Edit</button>
                            </a>
                            <form action="/savings/{{$saving->id}}" method="post">
                                @csrf
                                @method('delete')
                                <button type="submit">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
    </div>
    @endforeach

@endsection
