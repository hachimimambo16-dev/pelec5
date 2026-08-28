<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/person', function () {
    return view('person');
});
//Route::get('/page1/{artist}',function (string $artist){
    //return view('pages.page1',compact('artist'));
//})->name('p1');

Route::get('/dashboard', function (){
    return view('pages.dashboard');
});
Route::get('/p1', function () { 
    $artist = "Dixie and Joross";
    return view('pages.page1', compact('artist'));
});
Route::get('/p2', function (){
    return view('pages.page2');
});
Route::get('/p3', function (){
    return view('pages.page3');
});
Route::get('/p4', function (){
    return view('pages.page4');
});