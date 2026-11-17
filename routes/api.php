<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PatientQueueController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/pasien/antrian', [PatientQueueController::class, 'index']);
    });
});