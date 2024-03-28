<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;

class Dashboard extends Controller
{
    public function index(Request $request)
    {
            $d = auth()->user()->transactions;
            $categories = auth()->user()->categories;
        $months = $d->map(function ($v) {
            return $v->created_at->year . ' ' . $v->created_at->month;
        })->unique();

        $transactions = collect();
        $yearmonth = $request->get('yearmonth');
        $category = $request->get('category');

        if ($yearmonth || $category) {
            $transactions = auth()->user()->transactions();
            if ($yearmonth) {
                $yearmonthArray = explode(" ", $yearmonth);
                $transactions = $transactions->whereYear('created_at', $yearmonthArray[0])->whereMonth('created_at', $yearmonthArray[1]);
            }

            if ($category) {
                $transactions = $transactions->where('category_id', $category);
            }

            $transactions = $transactions->get();
        }
        return view('/dashboard/index')->with([
            'transactions' => $transactions,
            'months'  => $months,
            'categories'  => $categories,
        ]);
    }

}
