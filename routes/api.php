<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\StateController;
use Illuminate\Support\Facades\Route;

// Benchmark endpoints
Route::get('/ping', fn () => ['message' => 'pong']);        // no database
Route::get('/menu', [MenuController::class, 'index']);         // with database

// Octane keeps the app in memory: this counter proves it
Route::get('/counter', [StateController::class, 'counter']);

// State leak demo: break it, then fix it
Route::post('/leaky-cart', [CartController::class, 'addLeaky']);
Route::get('/leaky-cart', [CartController::class, 'showLeaky']);
Route::post('/cart', [CartController::class, 'add']);
Route::get('/cart', [CartController::class, 'show']);
