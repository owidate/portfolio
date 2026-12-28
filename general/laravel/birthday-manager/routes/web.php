<?php

use App\Http\Controllers\BirthdayController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BirthdayController::class, 'index']);
Route::post('/records', [BirthdayController::class, 'store']);
Route::put('/records/{id}', [BirthdayController::class, 'update']);
Route::delete('/records/{id}', [BirthdayController::class, 'destroy']);
