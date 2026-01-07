<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\CategoryController;
use App\Http\Controllers\API\ProductController;
use App\Http\Controllers\API\SaleController;
use App\Http\Controllers\API\DashboardController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/
Route::get('/test', function () {
    return response()->json([
        'success' => true,
        'message' => 'API is working!'
    ]);
});

// Public Routes (No Authentication Required)
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Protected Routes (Authentication Required)
Route::middleware('auth:sanctum')->group(function () {
    
    // Auth Routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    
    // Dashboard Routes
    Route::get('/dashboard', [DashboardController::class, 'index']);
    
    // Category Routes (Admin Only)
    Route::middleware('admin')->group(function () {
        Route::apiResource('categories', CategoryController::class);
    });
    
    // Product Routes
    Route::get('/products', [ProductController::class, 'index']); // All users
    Route::get('/products/{id}', [ProductController::class, 'show']); // All users
    Route::get('/products/low-stock/alert', [ProductController::class, 'lowStock']); // All users
    
    // Admin-only product routes
    Route::middleware('admin')->group(function () {
        Route::post('/products', [ProductController::class, 'store']);
        Route::put('/products/{id}', [ProductController::class, 'update']);
        Route::delete('/products/{id}', [ProductController::class, 'destroy']);
    });
    
    // Sale Routes
    Route::get('/sales', [SaleController::class, 'index']); // All users
    Route::get('/sales/{id}', [SaleController::class, 'show']); // All users
    Route::post('/sales', [SaleController::class, 'store']); // All users can create sales
    
    // Admin-only sale routes
    Route::middleware('admin')->group(function () {
        Route::delete('/sales/{id}', [SaleController::class, 'destroy']);
    });
});

// Fallback route for undefined API endpoints
Route::fallback(function () {
    return response()->json([
        'success' => false,
        'message' => 'API endpoint not found',
    ], 404);
});