<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Technician\JobController;
use App\Http\Controllers\Technician\ScheduleController;
use App\Http\Controllers\Technician\ConsultationController;

Route::get('/dashboard', [JobController::class, 'dashboard'])->name('dashboard');

// Job management
Route::prefix('jobs')->name('jobs.')->group(function () {
    Route::get('/', [JobController::class, 'index'])->name('index');
    Route::get('/{id}', [JobController::class, 'show'])->name('show');
    Route::post('/{id}/start', [JobController::class, 'start'])->name('start');
    Route::post('/{id}/diagnose', [JobController::class, 'diagnose'])->name('diagnose');
    Route::post('/{id}/complete', [JobController::class, 'complete'])->name('complete');
    Route::post('/{id}/update-status', [JobController::class, 'updateStatus'])->name('update-status');
});

// Schedule management
Route::prefix('schedule')->name('schedule.')->group(function () {
    Route::get('/', [ScheduleController::class, 'index'])->name('index');
    Route::put('/update', [ScheduleController::class, 'update'])->name('update');
});

// Consultation tickets answering
Route::prefix('consultations')->name('consultations.')->group(function () {
    Route::get('/', [ConsultationController::class, 'index'])->name('index');
    Route::get('/{id}', [ConsultationController::class, 'show'])->name('show');
    Route::post('/{id}/reply', [ConsultationController::class, 'reply'])->name('reply');
    Route::post('/{id}/resolve', [ConsultationController::class, 'resolve'])->name('resolve');
});
