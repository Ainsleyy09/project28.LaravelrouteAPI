<?php

use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\GenreController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// BOOKS
Route::apiResource('/books', BookController::class);
Route::post('/books/{id}', [BookController::class, 'update']);


// GENRE
Route::apiResource('/genre', GenreController::class);
Route::post('/genre/{id}', [GenreController::class, 'update']);

//Author
Route::apiResource('/author', AuthorController::class);
Route::post('/author/{id}', [AuthorController::class, 'update']);

