<?php

use App\Http\Controllers\AssetController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AssetController::class, 'index']);
Route::post('/records', [AssetController::class, 'store']);
Route::put('/records/{id}', [AssetController::class, 'update']);
Route::delete('/records/{id}', [AssetController::class, 'destroy']);
