<?php

use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\Route;

Route::get('/', [RoomController::class, 'index']);
Route::post('/records', [RoomController::class, 'store']);
Route::put('/records/{id}', [RoomController::class, 'update']);
Route::delete('/records/{id}', [RoomController::class, 'destroy']);
