<?php

use App\Http\Controllers\DoctorController;
use App\Http\Controllers\DoctorServiceController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ServiceController;
use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\EnsureClinicUser;
use Illuminate\Support\Facades\Route;

// 1. Admin only
// Keep this group first, so "doctors/create" is not read as a doctor ID.
Route::middleware(['auth', EnsureAdmin::class])->group(function () {
    Route::delete('patients/{patient}', [PatientController::class, 'destroy'])->name('patients.destroy');
    Route::resource('doctors', DoctorController::class)->except(['index', 'show']);
    Route::patch('doctors/{doctor}/toggle', [DoctorController::class, 'toggle'])->name('doctors.toggle');
    Route::post('doctors/{doctor}/schedules', [DoctorServiceController::class, 'store'])->name('schedules.store');
    Route::delete('schedules/{doctorService}', [DoctorServiceController::class, 'destroy'])->name('schedules.destroy');
    Route::resource('services', ServiceController::class)->except(['index', 'show', 'create']);
});

// 2. Admin and Staff
Route::middleware(['auth', EnsureClinicUser::class])->group(function () {
    Route::resource('patients', PatientController::class)->except('destroy');
    Route::resource('doctors', DoctorController::class)->only(['index', 'show']);
    Route::get('services', [ServiceController::class, 'index'])->name('services.index');
});
