<?php

use App\Http\Controllers\NotificationController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Authentication routes
Route::prefix('auth')->group(function () {
    Route::post('register', [UserController::class, 'register']);
    Route::post('login', [UserController::class, 'login']);
     Route::middleware('auth:api')->get('user', function (\Illuminate\Http\Request $request) {
        return response()->json($request->user());
    });
});

// Protected task routes
Route::middleware('auth:api')->group(function () {
    Route::apiResource('tasks', TaskController::class);
    Route::get('notifications', [NotificationController::class, 'index']);
});
