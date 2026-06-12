<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Customer\BookingController;
use App\Http\Controllers\Customer\ConsultationController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\Customer\ProfileController;

Route::get('/', function () {
    return response()->json(['message' => 'Welcome to IT Service Management System API']);
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    Route::post('/password/email', [PasswordResetController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::post('/password/reset', [PasswordResetController::class, 'reset'])->name('password.update');
});

Route::middleware('auth')->post('/logout', [LoginController::class, 'logout'])->name('logout');

// Customer Portal Routes (Requires Customer Role & Active Status)
Route::middleware(['auth', 'role:customer', 'active'])->group(function () {
    Route::get('/dashboard', function () {
        return response()->json(['message' => 'Welcome to the Customer Dashboard']);
    })->name('customer.dashboard');

    // Customer Bookings
    Route::prefix('bookings')->name('customer.bookings.')->group(function () {
        Route::get('/', [BookingController::class, 'index'])->name('index');
        Route::get('/{id}', [BookingController::class, 'show'])->name('show');
        Route::post('/', [BookingController::class, 'store'])->name('store');
        Route::post('/{id}/cancel', [BookingController::class, 'cancel'])->name('cancel');
        Route::post('/{id}/review', [BookingController::class, 'addReview'])->name('review');
    });

    // Customer Consultations
    Route::prefix('consultations')->name('customer.consultations.')->group(function () {
        Route::get('/', [ConsultationController::class, 'index'])->name('index');
        Route::get('/{id}', [ConsultationController::class, 'show'])->name('show');
        Route::post('/', [ConsultationController::class, 'store'])->name('store');
        Route::post('/{id}/message', [ConsultationController::class, 'sendMessage'])->name('message');
        Route::post('/{id}/close', [ConsultationController::class, 'close'])->name('close');
    });

    // Customer Sparepart Orders
    Route::prefix('orders')->name('customer.orders.')->group(function () {
        Route::get('/', [OrderController::class, 'index'])->name('index');
        Route::get('/{id}', [OrderController::class, 'show'])->name('show');
        Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout');
        Route::post('/{id}/payment-proof', [OrderController::class, 'uploadPaymentProof'])->name('payment-proof');
        Route::post('/{id}/cancel', [OrderController::class, 'cancel'])->name('cancel');
    });

    // Customer Profile
    Route::prefix('profile')->name('customer.profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'show'])->name('show');
        Route::put('/', [ProfileController::class, 'update'])->name('update');
    });
});
