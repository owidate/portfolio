<?php

use App\Http\Controllers\AnnouncementController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AnnouncementController::class, 'index']);
Route::post('/records', [AnnouncementController::class, 'store']);
Route::put('/records/{id}', [AnnouncementController::class, 'update']);
Route::delete('/records/{id}', [AnnouncementController::class, 'destroy']);
