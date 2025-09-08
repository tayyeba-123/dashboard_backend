<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\AdminController;

// Authentication
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Protected routes (require login)
Route::middleware('auth:sanctum')->group(function () {
    // Tasks (CRUD)
    Route::apiResource('tasks', TaskController::class);

    // Comments
    Route::post('/tasks/{id}/comments', [CommentController::class, 'store']);

    // Attachments
    Route::post('/tasks/{id}/attachments', [AttachmentController::class, 'store']);

    // Admin only
    Route::middleware('admin')->group(function () {
        Route::put('/tasks/{id}/assign', [AdminController::class, 'assign']);
        Route::get('/users', [AdminController::class, 'getUsers']);
        Route::get('/analytics', [AdminController::class, 'analytics']);
    });
});
