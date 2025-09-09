<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\AdminController;

// Public routes
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/user', function () {
        return auth()->user();
    });

    // Tasks - accessible to both users and admins with different permissions
    Route::apiResource('tasks', TaskController::class);
    
    // Comments and attachments
    Route::post('/tasks/{id}/comments', [CommentController::class, 'store']);
    Route::post('/tasks/{id}/attachments', [AttachmentController::class, 'store']);

    // Admin-only routes
    Route::middleware('admin')->group(function () {
        Route::put('/tasks/{id}/assign', [AdminController::class, 'assign']);
        Route::get('/users', [AdminController::class, 'getUsers']);
        Route::get('/analytics', [AdminController::class, 'analytics']);
    });
});