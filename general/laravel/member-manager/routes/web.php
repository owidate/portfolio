<?php

use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MemberController::class, 'index']);
Route::post('/records', [MemberController::class, 'store']);
Route::put('/records/{id}', [MemberController::class, 'update']);
Route::delete('/records/{id}', [MemberController::class, 'destroy']);
