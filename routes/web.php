<?php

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
    return view('/auth/welcome');
});

Route::resources([
    'Categories' => \App\Http\Controllers\CategoryController::class,
    'Savings'=> \App\Http\Controllers\SavingController::class,
    'Transactions'=> \App\Http\Controllers\TransactionController::class,
    'Users'=> \App\Http\Controllers\UserController::class,
]);
