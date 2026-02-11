<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\OrderController;

// ===== PUBLIKUS ÚTVONALAK (nincs autentikáció) =====

// Bejelentkezés
Route::post('/login', [AuthController::class, 'login']);

// Termékek listázása és részletek (vásárlók számára)
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);

// Kategóriák listázása
Route::get('/categories', [CategoryController::class, 'index']);

// Rendelés leadása (vásárló)
Route::post('/orders', [OrderController::class, 'store']);


// ===== VÉDETT ÚTVONALAK (Bearer token szükséges) =====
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

