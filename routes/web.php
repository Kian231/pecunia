<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SavingController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('/dashboard/welcome');
});


Route::middleware('auth')->group(function (){
    Route::get('/dashboard', function () {
        return view('/dashboard/index');
    })->name("dashboard");
        Route::resources([
            'categories' => CategoryController::class,
            'savings' => SavingController::class,
            'transactions' => TransactionController::class,
            'Users' => UserController::class,
        ]);
});
