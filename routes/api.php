<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;

//Public API Routes

// Register
Route::post('register', [AuthController::class, 'registerApi']);

// Login
Route::post('login', [AuthController::class, 'loginApi']);

//Protected API Routes
Route::middleware('auth:sanctum')->group(function () {

    // Logout 
    Route::post('logout', [AuthController::class, 'logoutApi']);

    // Profile
    Route::get('me', [AuthController::class, 'meApi']);

    // Bookings
    Route::get('bookings', [BookingController::class, 'indexApi']);
    Route::post('bookings', [BookingController::class, 'storeApi']);
    Route::get('bookings/{id}', [BookingController::class, 'showApi']);
    Route::put('bookings/{id}', [BookingController::class, 'updateApi']);
    Route::delete('bookings/{id}', [BookingController::class, 'destroyApi']);
});
