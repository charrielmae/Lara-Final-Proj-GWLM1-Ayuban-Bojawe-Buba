<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Support\AppointmentBooking;
use Illuminate\Support\Facades\Auth;

// Admin only. The role is checked in routes/member3.php.
class ApprovalController extends Controller
{
    // Pending bookings, grouped by date, with how full each date is.
    public function index()
    {
        $days = Appointment::with(['user', 'patient', 'doctor'])
            ->where('appointment_status', 'pending')
            ->orderBy('appointment_date')
            ->orderBy('start_time')
            ->get()
            ->groupBy('appointment_date');

        return view('appointments.approvals', [
            'days' => $days,
            'approved' => $days->map(fn ($bookings, $date) => Appointment::approvedOn($date)),
            'limit' => Appointment::DAILY_LIMIT,
        ]);
    }

    public function approve(Appointment $appointment, AppointmentBooking $booking)
    {
        if ($problem = $booking->approve($appointment, Auth::user())) {
            return back()->withErrors(['appointment_status' => $problem]);
        }

        return back()->with('success', "Appointment {$appointment->appointment_code} approved.");
    }

    public function decline(Appointment $appointment)
    {
        if (! $appointment->isPending()) {
            return back()->withErrors(['appointment_status' => 'Only a pending booking can be declined.']);
        }

        $appointment->update(['appointment_status' => 'declined']);

        return back()->with('success', "Appointment {$appointment->appointment_code} declined.");
    }
}
