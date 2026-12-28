<?php

use App\Http\Controllers\CampaignController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CampaignController::class, 'index']);
Route::post('/records', [CampaignController::class, 'store']);
Route::put('/records/{id}', [CampaignController::class, 'update']);
Route::delete('/records/{id}', [CampaignController::class, 'destroy']);
