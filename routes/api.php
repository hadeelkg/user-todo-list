<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application.
|
*/

Route::post('/login', [UserController::class, 'login']);

Route::apiResource('users', UserController::class);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [UserController::class, 'logout']);
    // Nested route: get tasks of a specific user
    Route::get('users/{user}/tasks', [TaskController::class, 'userTasks']);
    // Resource routes for tasks
    Route::apiResource('tasks', TaskController::class);
    // Dashboard statistics route
    Route::get('/statistics', [DashboardController::class, 'statistics']);
});
