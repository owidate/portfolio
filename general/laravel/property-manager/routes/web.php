<?php

use App\Http\Controllers\PropertyController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PropertyController::class, 'index']);
Route::post('/records', [PropertyController::class, 'store']);
Route::put('/records/{id}', [PropertyController::class, 'update']);
Route::delete('/records/{id}', [PropertyController::class, 'destroy']);
