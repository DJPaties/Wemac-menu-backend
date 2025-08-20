<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MenuItemController;

// ============================
// Public Routes
// ============================
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{category}', [CategoryController::class, 'show']);

Route::get('/menu-items', [MenuItemController::class, 'index']);
Route::get('/menu-items/{menu_item}', [MenuItemController::class, 'show']);

Route::post('/register', [AuthController::class, 'register']);
Route::post('/loginAdmin', [AuthController::class, 'login']);

// ============================
// Protected Routes (require login)
// ============================
Route::middleware('api_token')->group(function () {
    Route::post('/categories', [CategoryController::class, 'store']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::put('/categories/{category}', [CategoryController::class, 'update']);
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy']);

    Route::post('/menu-items', [MenuItemController::class, 'store']);
    Route::put('/menu-items/{menu_item}', [MenuItemController::class, 'update']);
    Route::delete('/menu-items/{menu_item}', [MenuItemController::class, 'destroy']);
});
