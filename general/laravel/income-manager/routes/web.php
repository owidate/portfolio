<?php

use App\Http\Controllers\IncomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [IncomeController::class, 'index']);
Route::post('/records', [IncomeController::class, 'store']);
Route::put('/records/{id}', [IncomeController::class, 'update']);
Route::delete('/records/{id}', [IncomeController::class, 'destroy']);
