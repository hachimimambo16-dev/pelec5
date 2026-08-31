<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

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
Route::get('/p1',function (){
    return view('pages.page1');
});
//Route::get('/p2/{book}',function (string $book){return view('pages.page2',compact('book'));});

Route::get('/p3', function (){
    return view('pages.page3');
});
Route::get('/p4', function (){
    return view('pages.page4');
});
Route::get('/p2', [BookController::class, 'index']); 
Route::get('/book-form', [BookController::class, 'show_add_form']); 
Route::post('/add-book', [BookController::class, 'do_add']); 
Route::get('/edit-book/{id}', [BookController::class, 'show_edit_form']); 
Route::post('/update-book', [BookController::class, 'do_update']); 
Route::get('/delete-book/{id}', [BookController::class, 'do_delete']); 
