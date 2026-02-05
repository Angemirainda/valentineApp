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
    return view('welcome');
});

Route::get('/introduction', function () {
    return view('introduction');
});

Route::get('/question', function () {
    return view('question');
});

Route::get('/final', function () {
    return view('final');
});

Route::get('/finalno', function () {
    return view('finalno');
});