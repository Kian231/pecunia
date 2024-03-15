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

        $yearmonth = $request->get('yearmonth');
        if ($yearmonth) {
            $yearmonthArray = explode(" ", $yearmonth);
            $transactions = auth()->user()->transactions()->whereYear('created_at', $yearmonthArray[0])->whereMonth('created_at', $yearmonthArray[1])->get();
        } else {
            $transactions = collect();
        }
//        dd($yearmonthArray);

        return view('/dashboard/index')->with([
            'transactions' => $transactions,
            'months'  => $months,
        ]);
    }

}
