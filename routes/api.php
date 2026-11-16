<?php

use Illuminate\Support\Facades\Route;
// nanti: use App\Http\Controllers\Api\AuthController;

Route::prefix('v1')->group(function () {
    // Route::post('/login', [AuthController::class, 'login']);
    // Route::middleware('auth:sanctum')->group(function () { ... });
});