<?php

use App\Http\Controllers\PackingItemController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PackingItemController::class, 'index']);
Route::post('/records', [PackingItemController::class, 'store']);
Route::put('/records/{id}', [PackingItemController::class, 'update']);
Route::delete('/records/{id}', [PackingItemController::class, 'destroy']);
