<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Saving;
use App\Http\Requests\StoreSavingRequest;
use App\Http\Requests\UpdateSavingRequest;

class SavingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('/savings/index')->with([
            'savings' => auth()->user()->savings
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('/savings/create')->with([
            'savings' => saving::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSavingRequest $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'amount' => 'required',
        ]);

        $saving = new Saving();
        $saving->title = $request->title;
        $saving->description = $request->description;
        $saving->amount = $request->amount;
        $saving->user_id = auth()->id();
        $saving->save();
        return redirect('/savings');
    }

    /**
     * Display the specified resource.
     */
    public function show(Saving $saving)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Saving $saving)
    {
        return view('/savings/edit')->with([
            'saving' => $saving,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSavingRequest $request, Saving $saving)
    {
        $request->validate([
            'title' => 'required' ,
            'description' => 'required',
            'amount' => 'required',
        ]);

        $saving->title = $request->title;
        $saving->description = ($request->description);
        $saving->amount = $request->amount;
        $saving->save();
        //dd($request->members);
        return redirect('/savings');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Saving $saving)
    {
        $saving->delete();
        return redirect('/savings');
    }
}
