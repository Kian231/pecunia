<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class Dashboard extends Controller
{
    public function index(Request $request)
    {
        $d = auth()->user()->transactions;
        $months = $d->map(function ($v) {
            return $v->created_at->year . ' ' . $v->created_at->month;
        })->unique();

        /*$d = auth()->user()->transactions;
        $year = $d->map(function ($v) {
            return $v->created_at->year;
        })->unique();*/


        return view('/dashboard/index')->with([
            'transactions' => auth()->user()->transactions()->whereYear('created_at' , 2024)->whereMonth('created_at', 1)->get(),
            'months'  => $months,
        ]);
    }

}
