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
        return view('/Savings/index')->with([
            'savings' => saving::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('/Savings/create')->with([
            'savings' => saving::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSavingRequest $request)
    {
        $saving = new Saving();
        $saving->title = $request->title;
        $saving->description = $request->description;
        $saving->save();
        return redirect('/Savings/index');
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
        return view('/Savings/edit')->with([
            'saving' => $saving
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSavingRequest $request, Saving $saving)
    {
        $saving->title = $request->title;
        $saving->description = $request->description;
        $saving->save();
        //dd($request->members);
        return redirect('/Savings/index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Saving $saving)
    {
        $saving->delete();
        return redirect('/Savings/index');
    }
}
