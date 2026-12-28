<?php

use App\Http\Controllers\NoteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [NoteController::class, 'index']);
Route::post('/records', [NoteController::class, 'store']);
Route::put('/records/{id}', [NoteController::class, 'update']);
Route::delete('/records/{id}', [NoteController::class, 'destroy']);
