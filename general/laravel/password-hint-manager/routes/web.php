<?php

use App\Http\Controllers\PasswordHintController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PasswordHintController::class, 'index']);
Route::post('/records', [PasswordHintController::class, 'store']);
Route::put('/records/{id}', [PasswordHintController::class, 'update']);
Route::delete('/records/{id}', [PasswordHintController::class, 'destroy']);
