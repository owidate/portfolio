<?php

use App\Http\Controllers\MenuItemController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MenuItemController::class, 'index']);
Route::post('/records', [MenuItemController::class, 'store']);
Route::put('/records/{id}', [MenuItemController::class, 'update']);
Route::delete('/records/{id}', [MenuItemController::class, 'destroy']);
