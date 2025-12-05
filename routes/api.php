<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

Route::get('/books', [BookController::class, 'index']);

Route::post('/books', [BookController::class, 'store']);

Route::get('/books/{id}', [BookController::class, 'show']);

Route::get('/books/search/{text}', [BookController::class, 'search']);

Route::get('/statistics/expensive-books', [BookController::class, 'expensiveBooks']);

Route::get('/statistics/popular-categories', [BookController::class, 'popularCategories']);

Route::get('/statistics/top-fantasy-and-sci-fi', [BookController::class, 'topFantasyAndSciFiBooks']);
