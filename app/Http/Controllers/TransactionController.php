<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionRequest;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('/transactions/index')->with([
            'transactions' => auth()->user()->transactions
            ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('/transactions/create', [
            'categories' => Category::where('user_id', auth()->id())->get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTransactionRequest $request)
    {
        $request->validate([
            'title' => 'required',
            'amount' => 'required',
            'categories' => 'required',
        ]);

        $transaction = new Transaction();
        $transaction->user_id = auth()->id();
        $transaction->title = $request->title;
        $transaction->amount = $request->amount;
        if($request->categories != null) {
            $transaction->category_id = $request->categories;
        } else {
            $transaction->category_id = -1;
        }
        $transaction->save();
        return redirect('/transactions');
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaction $transaction)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaction $transaction)
    {
        return view('transactions.edit')->with([
            "transaction"=> $transaction,
            'categories' => Category::where('user_id', auth()->id())->get()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTransactionRequest $request, Transaction $transaction)
    {
        $request->validate([
            'title' => 'required',
            'amount' => 'required',
        ]);

        $transaction->title = $request->title;
        $transaction->amount = $request->amount;
        if ($transaction->user_id === auth()->user()->id)
            $transaction->save();
        return redirect('/transactions');
    }





    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaction $transaction)
    {
        if ($transaction->user_id === auth()->id()) {
            $transaction->delete();
        }
        return redirect('/transactions');
    }
}
