<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\Api\UserController;

// Login dan Register API
Route::post('/login', [LoginController::class, 'loginApi']);
Route::post('/register', [LoginController::class, 'register']);

// API yang membutuhkan autentikasi
Route::middleware('auth:sanctum')->group(function () {

    // CRUD User
    Route::apiResource('users', UserController::class);

    // Mengambil daftar User
    Route::get('/users-list', [UserController::class, 'getData'])
        ->name('list-users');

    // Logout API
    Route::post('/logout', [LoginController::class, 'logoutApi']);
});
