<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\GreetingController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\StatsController;
use Illuminate\Support\Facades\Route;

// The food ordering API
Route::post('/login', [AuthController::class, 'login']);
Route::get('/menu', [MenuController::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/orders', [OrderController::class, 'index']);
    Route::post('/orders', [OrderController::class, 'store']);
});

// Which worker answered, and does it remember? (normal vs Octane)
Route::get('/stats', StatsController::class);

// Octane mistake 1: static property (memory leak / shared data)
Route::post('/leaky-cart', [CartController::class, 'addLeaky']);
Route::get('/leaky-cart', [CartController::class, 'showLeaky']);
Route::post('/cart', [CartController::class, 'add']);
Route::get('/cart', [CartController::class, 'show']);

// Octane mistake 2: request injected into a singleton
Route::get('/greeting', [GreetingController::class, 'broken']);
Route::get('/greeting-fixed', [GreetingController::class, 'fixed']);
