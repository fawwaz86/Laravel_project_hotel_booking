<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;

//First page
Route::get('/', function () {
    return redirect()->route('login');
});

//Login routes 
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

//Register routes 
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Login only
Route::middleware('auth')->group(function () {
    //Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    //Home 
    Route::get('/home', function () {
        return view('home');
    })->name('home');

    // Profile
    Route::get('/profile', [AuthController::class, 'showProfile'])->name('profile');
    Route::get('/profile/edit', [AuthController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::delete('/profile', [AuthController::class, 'deleteProfile'])->name('profile.delete');

    // Bookings
    //Booking List page
    Route::get('/bookings', [BookingController::class, 'showBooking'])->name('bookings');
    //Booking form
    Route::get('/bookings/create', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    //View Booking details
    Route::get('/bookings/{id}', [BookingController::class, 'show'])->name('bookings.show');
    //Edit Booking form
    Route::get('/bookings/{id}/edit', [BookingController::class, 'edit'])->name('bookings.edit');
    Route::put('/bookings/{id}', [BookingController::class, 'update'])->name('bookings.update');
    //Delete Booking
    Route::delete('/bookings/{id}', [BookingController::class, 'destroy'])->name('bookings.destroy');

    // Admin-only routes 
    Route::middleware('admin')->group(function () {
        // Show form to register 
        Route::get('/register-admin', function () {
            return view('register_admin');
        })->name('register_admin_form');

        // Handle registration 
        Route::post('/register-admin', [AuthController::class, 'registerAdmin'])
            ->name('register_admin');
    });
});
