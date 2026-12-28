<?php

use App\Http\Controllers\PodcastController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PodcastController::class, 'index']);
Route::post('/records', [PodcastController::class, 'store']);
Route::put('/records/{id}', [PodcastController::class, 'update']);
Route::delete('/records/{id}', [PodcastController::class, 'destroy']);
