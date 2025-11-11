<?php
// routes/api.php

use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

// Route eksplisit untuk semua method
Route::get('/books', [BookController::class, 'index']);
Route::post('/books', [BookController::class, 'store']);
Route::get('/books/{id}', [BookController::class, 'show']);
Route::put('/books/{id}', [BookController::class, 'update']);
Route::delete('/books/{id}', [BookController::class, 'destroy']);

// Atau gunakan group dengan prefix
Route::prefix('v1')->group(function () {
    Route::apiResource('books', BookController::class);
});
