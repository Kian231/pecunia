@extends("layout.layout2")

@section("title","Savings")

@section("content")
    <br>
<div class="saving-width">
    <div class="saving-mbox">
        <div class="title-create">
            <h1 class="category-text">Savings</h1>
            <br>
            <a href="/savings/create" class="title-index">
                <button>Create New Saving</button>
            </a><br>
        </div>

        @foreach ($savings as $saving)
            <div class="saving-width">
                <div class="saving-box">
                    <div class="saving-columns">
                        <div class="saving-btnspace">
                            {{$saving->title}} | € {{ number_format($saving->amount, 2, ',', '.') }}
                            | {{$saving->desciption}}
                        </div>
                        <div class="saving-btns">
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
    @endforeach
    </div>
</div>
@endsection
