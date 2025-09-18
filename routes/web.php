<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/', function () {
    return redirect()->route('books.index');
});

Route::resource('author', AuthorController::class);
Route::resource('books', BookController::class);
Route::resource('categories', CategoryController::class);