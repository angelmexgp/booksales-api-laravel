<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\AdminGenreController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AdminAuthorController;

Route::get('/genres', [GenreController::class, 'index']);

Route::get('/genres', [AdminGenreController::class, 'index']);
Route::post('/genres', [AdminGenreController::class, 'store']);

Route::get('/authors', [AdminAuthorController::class, 'index']);
Route::post('/authors', [AdminAuthorController::class, 'store']);

Route::get('/admin', function () {
    return view('admin');
});

Route::put('/genres/{id}', [AdminGenreController::class, 'update']);
Route::delete('/genres/{id}', [AdminGenreController::class, 'destroy']);

Route::put('/authors/{id}', [AdminAuthorController::class, 'update']);
Route::delete('/authors/{id}', [AdminAuthorController::class, 'destroy']);
