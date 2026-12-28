<?php

use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BookController::class, 'index']);
Route::post('/records', [BookController::class, 'store']);
Route::put('/records/{id}', [BookController::class, 'update']);
Route::delete('/records/{id}', [BookController::class, 'destroy']);
