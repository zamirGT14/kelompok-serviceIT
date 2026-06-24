<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Customer\BookingController;
use App\Http\Controllers\Customer\ConsultationController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\Customer\ProfileController;

// Public Pages
Route::get('/', function () {
    $categories = \App\Models\ServiceCategory::where('is_active', true)->with('services')->get();
    $products = \App\Models\Product::where('is_active', true)->with(['category', 'images'])->take(4)->get();
    return view('welcome', compact('categories', 'products'));
})->name('home');

Route::get('/services', function () {
    $categories = \App\Models\ServiceCategory::where('is_active', true)->with('services')->get();
    return view('public.services', compact('categories'));
})->name('services');

Route::get('/products', function () {
    $products = \App\Models\Product::where('is_active', true)->with(['category', 'images'])->paginate(12);
    return view('public.products', compact('products'));
})->name('products');

Route::get('/products/{slug}', function ($slug) {
    $product = \App\Models\Product::where('slug', $slug)->where('is_active', true)->with(['category', 'images'])->firstOrFail();
    $provinces = \App\Models\Province::orderBy('name', 'asc')->get();
    return view('public.product-detail', compact('product', 'provinces'));
})->name('product.detail');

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
    Route::get('/dashboard', [BookingController::class, 'dashboard'])->name('customer.dashboard');

    // Customer Bookings
    Route::prefix('bookings')->name('customer.bookings.')->group(function () {
        Route::get('/', [BookingController::class, 'index'])->name('index');
        Route::get('/create', [BookingController::class, 'create'])->name('create');
        Route::get('/{id}', [BookingController::class, 'show'])->name('show');
        Route::post('/', [BookingController::class, 'store'])->name('store');
        Route::post('/{id}/cancel', [BookingController::class, 'cancel'])->name('cancel');
        Route::post('/{id}/cancel-with-fee', [BookingController::class, 'cancelWithDiagnosisFee'])->name('cancel-with-fee');
        Route::post('/{id}/payment-proof', [BookingController::class, 'uploadPaymentProof'])->name('payment-proof');
        Route::post('/{id}/review', [BookingController::class, 'addReview'])->name('review');
    });

    // Customer Consultations
    Route::prefix('consultations')->name('customer.consultations.')->group(function () {
        Route::get('/', [ConsultationController::class, 'index'])->name('index');
        Route::get('/create', [ConsultationController::class, 'create'])->name('create');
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

    // Location Routes
    Route::prefix('location')->name('location.')->group(function () {
        Route::get('/regencies/{province_id}', [\App\Http\Controllers\LocationController::class, 'getRegencies'])->name('regencies');
        Route::get('/districts/{regency_id}', [\App\Http\Controllers\LocationController::class, 'getDistricts'])->name('districts');
        Route::get('/samarinda/districts', [\App\Http\Controllers\LocationController::class, 'getSamarindaDistricts'])->name('samarinda.districts');
        Route::get('/villages/{district_id}', [\App\Http\Controllers\LocationController::class, 'getVillages'])->name('villages');
    });
});
