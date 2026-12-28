<?php

use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ContactController::class, 'index']);
Route::post('/records', [ContactController::class, 'store']);
Route::put('/records/{id}', [ContactController::class, 'update']);
Route::delete('/records/{id}', [ContactController::class, 'destroy']);
