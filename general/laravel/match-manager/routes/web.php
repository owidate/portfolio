<?php

use App\Http\Controllers\MatchController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MatchController::class, 'index']);
Route::post('/records', [MatchController::class, 'store']);
Route::put('/records/{id}', [MatchController::class, 'update']);
Route::delete('/records/{id}', [MatchController::class, 'destroy']);
