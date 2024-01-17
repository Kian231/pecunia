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
Route::get('/Categories/index', function () {
    return view('/Categories/index');
});
Route::get('/Savings/index', function () {
    return view('/Savings/index');
});
