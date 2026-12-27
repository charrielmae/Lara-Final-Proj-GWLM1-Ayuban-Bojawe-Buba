<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AvailedServiceController;
use App\Http\Controllers\DoctorDashboardController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

// Public Landing & Auth (3 Portals: Customer, Doctor, Admin)
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/customer/login', [AuthController::class, 'showPortal'])->defaults('portal', 'customer')->name('portal.customer');
Route::get('/doctor/login', [AuthController::class, 'showPortal'])->defaults('portal', 'doctor')->name('portal.doctor');
Route::get('/admin/login', [AuthController::class, 'showPortal'])->defaults('portal', 'admin')->name('portal.admin');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Shared Authenticated Navigation Routes (Admin & Customer)
Route::middleware('auth')->group(function () {
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
    Route::delete('/appointments/{id}', [AppointmentController::class, 'destroy'])->name('appointments.destroy');

    Route::post('/availed-services', [AvailedServiceController::class, 'store'])->name('availed-services.store');
    Route::delete('/availed-services/{id}', [AvailedServiceController::class, 'destroy'])->name('availed-services.destroy');

    // Staff (Frontdesk & Cashier)
    Route::get('/staff', [\App\Http\Controllers\StaffController::class, 'index'])->name('staff.index');
    Route::patch('/staff/appointments/{id}/queue', [\App\Http\Controllers\StaffController::class, 'updateQueue'])->name('staff.appointments.queue');
    Route::patch('/staff/appointments/{id}/cancel', [\App\Http\Controllers\StaffController::class, 'cancelNoShow'])->name('staff.appointments.cancel');

    // Doctor Dashboard
    Route::prefix('doctor')->name('doctor.')->group(function () {
        Route::get('/dashboard', [DoctorDashboardController::class, 'index'])->name('dashboard');
        Route::patch('/status', [DoctorDashboardController::class, 'updateStatus'])->name('status.update');
        Route::patch('/appointments/{appointment}/status', [DoctorDashboardController::class, 'updateAppointmentStatus'])->name('appointments.status');
        Route::patch('/appointments/{appointment}/remarks', [DoctorDashboardController::class, 'updateRemarks'])->name('appointments.remarks');
        Route::post('/calendar/leave', [DoctorDashboardController::class, 'toggleLeaveDate'])->name('calendar.leave');
        Route::patch('/services/{doctorService}/toggle', [DoctorDashboardController::class, 'toggleService'])->name('services.toggle');
    });
});

// Member 2: patients, doctors, services, schedules
require __DIR__.'/member2.php';
