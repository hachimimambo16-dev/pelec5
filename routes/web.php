<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/person', function () {
    return view('person');
});
Route::get('/page1/{artist}',function (string $artist){
    return view('pages.page1',compact('artist'));
})->name('p1');