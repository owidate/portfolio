<?php

use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WishlistController::class, 'index']);
Route::post('/records', [WishlistController::class, 'store']);
Route::put('/records/{id}', [WishlistController::class, 'update']);
Route::delete('/records/{id}', [WishlistController::class, 'destroy']);
