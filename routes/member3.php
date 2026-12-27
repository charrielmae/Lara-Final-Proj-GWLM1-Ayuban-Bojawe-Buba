<?php

// Member 3 (Buba): appointments, availed services, check-in queue and reminders.

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\AvailedServiceController;
use App\Http\Controllers\CheckInController;
use App\Http\Controllers\ReminderController;
use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\EnsureClinicUser;
use Illuminate\Support\Facades\Route;

// 1. Admin only: approving, declining and deleting
Route::middleware(['auth', EnsureAdmin::class])->group(function () {
    Route::get('appointments/approvals', [ApprovalController::class, 'index'])->name('appointments.approvals');
    Route::patch('appointments/{appointment}/approve', [ApprovalController::class, 'approve'])->name('appointments.approve');
    Route::patch('appointments/{appointment}/decline', [ApprovalController::class, 'decline'])->name('appointments.decline');
    Route::delete('appointments/{appointment}', [AppointmentController::class, 'destroy'])->name('appointments.destroy');
    Route::delete('availed-services/{availedService}', [AvailedServiceController::class, 'destroy'])->name('availed-services.destroy');
});

// 2. Admin and Staff
// Keep groups 1 and 2 before group 3, so "appointments/queue" is not read as an appointment ID.
Route::middleware(['auth', EnsureClinicUser::class])->group(function () {
    Route::get('appointments/queue', [CheckInController::class, 'index'])->name('appointments.queue');
    Route::post('appointments/{appointment}/check-in', [CheckInController::class, 'store'])->name('appointments.checkin');
    Route::get('appointments/{appointment}/slip', [CheckInController::class, 'slip'])->name('appointments.slip');
    Route::resource('appointments', AppointmentController::class)->only(['edit', 'update']);

    Route::post('availed-services', [AvailedServiceController::class, 'store'])->name('availed-services.store');

    Route::get('reminders', [ReminderController::class, 'index'])->name('reminders.index');
    Route::post('reminders/send-all', [ReminderController::class, 'sendAll'])->name('reminders.send-all');
    Route::post('reminders/{appointment}', [ReminderController::class, 'send'])->name('reminders.send');
});

// 3. Everyone logged in. The controller limits a customer to their own appointments.
Route::middleware('auth')->group(function () {
    Route::get('appointments/availability', [AppointmentController::class, 'availability'])->name('appointments.availability');
    Route::resource('appointments', AppointmentController::class)->only(['index', 'create', 'store', 'show']);
    Route::patch('appointments/{appointment}/status', [AppointmentController::class, 'updateStatus'])->name('appointments.status');
});
