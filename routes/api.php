<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PlantController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);
Route::apiResource('plants', PlantController::class)->only(['index', 'show']);

// Protected
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::get('/profile',  [AuthController::class, 'profile']);
    Route::post('/logout',  [AuthController::class, 'logout']);
    Route::apiResource('plants', PlantController::class)->only(['store', 'update', 'destroy']);
});
