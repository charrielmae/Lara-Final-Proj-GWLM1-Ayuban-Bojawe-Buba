<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DoctorCalendarController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\DoctorDashboardController;
use App\Http\Controllers\DoctorProfileController;
use App\Http\Controllers\DoctorServicePanelController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\StaffController;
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
    // Doctor profile photo upload (kept from dev-member1-Ayuban)
    Route::post('/doctors/{id}/photo', [DoctorController::class, 'uploadPhoto'])->name('doctors.photo');

    // Staff (Frontdesk & Cashier)
    Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
    Route::patch('/staff/appointments/{id}/queue', [StaffController::class, 'updateQueue'])->name('staff.appointments.queue');
    Route::patch('/staff/appointments/{id}/approve', [StaffController::class, 'approveAppointment'])->name('staff.appointments.approve');
    Route::patch('/staff/appointments/{id}/cancel', [StaffController::class, 'cancelNoShow'])->name('staff.appointments.cancel');

    // Doctor Dashboard & Calendar
    Route::prefix('doctor')->name('doctor.')->group(function () {
        Route::get('/dashboard', [DoctorDashboardController::class, 'index'])->name('dashboard');
        Route::get('/calendar', [DoctorCalendarController::class, 'index'])->name('calendar.index');
        Route::post('/calendar/save', [DoctorCalendarController::class, 'save'])->name('calendar.save');
        Route::delete('/calendar/{date}', [DoctorCalendarController::class, 'destroy'])->name('calendar.destroy');
        Route::get('/profile', [DoctorProfileController::class, 'index'])->name('profile.index');
        Route::post('/profile/photo', [DoctorProfileController::class, 'updatePhoto'])->name('profile.photo');
        Route::put('/profile/info', [DoctorProfileController::class, 'updateInfo'])->name('profile.info');
        Route::put('/profile/bio', [DoctorProfileController::class, 'updateBio'])->name('profile.bio');
        Route::put('/profile/security', [DoctorProfileController::class, 'updateSecurity'])->name('profile.security');
        Route::get('/services', [DoctorServicePanelController::class, 'index'])->name('services.index');
        Route::put('/services/{doctorService}', [DoctorServicePanelController::class, 'update'])->name('services.update');
        Route::patch('/status', [DoctorDashboardController::class, 'updateStatus'])->name('status.update');
        Route::patch('/appointments/{appointment}/status', [DoctorDashboardController::class, 'updateAppointmentStatus'])->name('appointments.status');
        Route::patch('/appointments/{appointment}/remarks', [DoctorDashboardController::class, 'updateRemarks'])->name('appointments.remarks');
        Route::post('/calendar/leave', [DoctorDashboardController::class, 'toggleLeaveDate'])->name('calendar.leave');
        Route::patch('/services/{doctorService}/toggle', [DoctorDashboardController::class, 'toggleService'])->name('services.toggle');
    });
});

// Member 2: patients, doctors, services, schedules
require __DIR__.'/member2.php';
Route::middleware('auth')->get('/doctors', [DoctorController::class, 'index'])->name('doctors.index');
Route::middleware('auth')->get('/doctors/{doctor}', [DoctorController::class, 'show'])->name('doctors.show');
Route::middleware('auth')->get('/services', [\App\Http\Controllers\ServiceController::class, 'index'])->name('services.index');

// Member 3: appointments, availed services, check-in and reminders
require __DIR__.'/member3.php';
Route::get('/login', fn () => redirect()->route('landing'));