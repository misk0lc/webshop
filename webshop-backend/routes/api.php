<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CustomerAuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\BankCardController;

// ===== PUBLIKUS ÚTVONALAK (nincs autentikáció) =====

// Admin bejelentkezés
Route::post('/login', [AuthController::class, 'login']);

// Vásárló autentikáció
Route::post('/customer/register', [CustomerAuthController::class, 'register']);
Route::post('/customer/login', [CustomerAuthController::class, 'login']);

// Termékek listázása és részletek (vásárlók számára)
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);

// Kategóriák listázása
Route::get('/categories', [CategoryController::class, 'index']);

// Rendelés leadása (vásárló)
Route::post('/orders', [OrderController::class, 'store']);


// ===== VÉDETT ÚTVONALAK (Bearer token szükséges) =====

// Admin útvonalak
Route::middleware('auth:sanctum')->group(function () {
    
    // Autentikáció
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Vásárlók kezelése (CRUD)
    Route::apiResource('customers', CustomerController::class);

    // Termékek kezelése (CRUD) - admin
    Route::post('/products', [ProductController::class, 'store']);
    Route::put('/products/{id}', [ProductController::class, 'update']);
    Route::delete('/products/{id}', [ProductController::class, 'destroy']);

    // Rendelések listázása (admin)
    Route::get('/orders', [OrderController::class, 'index']);
    Route::get('/orders/{id}', [OrderController::class, 'show']);
});

// Vásárló védett útvonalak
Route::prefix('customer')->group(function () {
    // Auth routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [CustomerAuthController::class, 'logout']);
        Route::get('/me', [CustomerAuthController::class, 'me']);
        Route::put('/profile', [CustomerAuthController::class, 'updateProfile']);
        
        // Bank cards management
        Route::get('/{customerId}/bank-cards', [BankCardController::class, 'index']);
        Route::post('/bank-cards', [BankCardController::class, 'store']);
        Route::put('/bank-cards/{id}', [BankCardController::class, 'update']);
        Route::delete('/bank-cards/{id}', [BankCardController::class, 'destroy']);
        Route::put('/bank-cards/{id}/set-default', [BankCardController::class, 'setDefault']);
    });
});
