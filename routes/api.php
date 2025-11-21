<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// --- Auth routes ---
Route::post('/register', [AuthController::class, 'register']); // Register user
Route::post('/login', [AuthController::class, 'login']);       // Login user

// --- Protected routes ---
Route::middleware('auth:sanctum')->group(function () {

    // --- User routes ---
    Route::get('/users', [UserController::class, 'index']);            // List all users
    Route::get('/users/{id}', [UserController::class, 'show']);        // View user details
    Route::post('/users/{id}/assign-role', [UserController::class, 'assignRole']); // Assign role
    Route::post('/users/{id}/remove-role', [UserController::class, 'removeRole']); // Remove role

    // --- Role routes ---
    Route::middleware('role:admin')->group(function () {
        Route::get('/roles', [RoleController::class, 'index']);           // List all roles
        Route::post('/roles', [RoleController::class, 'store']);          // Create role
        Route::put('/roles/{id}', [RoleController::class, 'update']);     // Update role
        Route::delete('/roles/{id}', [RoleController::class, 'destroy']); // Delete role

        Route::post('/roles/{id}/assign-permission', [RoleController::class, 'assignPermission']);   // Assign permission
        Route::post('/roles/{id}/remove-permission', [RoleController::class, 'removePermission']);   // Remove permission
    });

    // --- Permission routes ---
    Route::get('/permissions', [PermissionController::class, 'index']);  // List all permissions
    Route::post('/permissions', [PermissionController::class, 'store']); // Create permission
    Route::put('/permissions/{id}', [PermissionController::class, 'update']); // Update permission
    Route::delete('/permissions/{id}', [PermissionController::class, 'destroy']); // Delete permission

    // --- Logout ---
    Route::post('/logout', [AuthController::class, 'logout']);
});
