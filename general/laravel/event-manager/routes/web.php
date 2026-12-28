<?php

use App\Http\Controllers\EventController;
use Illuminate\Support\Facades\Route;

Route::get('/', [EventController::class, 'index']);
Route::post('/records', [EventController::class, 'store']);
Route::put('/records/{id}', [EventController::class, 'update']);
Route::delete('/records/{id}', [EventController::class, 'destroy']);
