<?php

use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CommentController::class, 'index']);
Route::post('/records', [CommentController::class, 'store']);
Route::put('/records/{id}', [CommentController::class, 'update']);
Route::delete('/records/{id}', [CommentController::class, 'destroy']);
