<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\TechnicianController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;

Route::get('/dashboard', [BookingController::class, 'dashboard'])->name('dashboard');

// Booking Management
Route::prefix('bookings')->name('bookings.')->group(function () {
    Route::get('/', [BookingController::class, 'index'])->name('index');
    Route::get('/{id}', [BookingController::class, 'show'])->name('show');
    Route::post('/{id}/assign', [BookingController::class, 'assignTechnician'])->name('assign');
    Route::patch('/{id}/status', [BookingController::class, 'updateStatus'])->name('update-status');
    Route::patch('/{id}/cost', [BookingController::class, 'updateCost'])->name('update-cost');
});

// Technician Management (using resource for create/edit Blade support)
Route::resource('technicians', TechnicianController::class);

// Product & Inventory Management (using resource for create/edit Blade support)
Route::get('/products/export-template', [ProductController::class, 'downloadTemplate'])->name('products.download-template');
Route::post('/products/import', [ProductController::class, 'import'])->name('products.import');
Route::resource('products', ProductController::class);

// Reporting & Analytics
Route::prefix('reports')->name('reports.')->group(function () {
    Route::get('/', [ReportController::class, 'revenueReport'])->name('index'); // maps to main reports page
    Route::get('/revenue', [ReportController::class, 'revenueReport'])->name('revenue');
    Route::get('/bookings', [ReportController::class, 'bookingReport'])->name('bookings');
    Route::get('/technicians', [ReportController::class, 'technicianReport'])->name('technicians');
    Route::post('/export/pdf', [ReportController::class, 'exportPdf'])->name('export-pdf');
    Route::post('/export/excel', [ReportController::class, 'exportExcel'])->name('export-excel');
});

// System Settings
Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
