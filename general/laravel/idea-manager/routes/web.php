<?php

use App\Http\Controllers\IdeaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [IdeaController::class, 'index']);
Route::post('/records', [IdeaController::class, 'store']);
Route::put('/records/{id}', [IdeaController::class, 'update']);
Route::delete('/records/{id}', [IdeaController::class, 'destroy']);
