<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class CheckInController extends Controller
{
    // Today's queue: who is waiting, and who has not arrived yet.
    public function index()
    {
        $today = Appointment::with(['user', 'patient', 'doctor'])
            ->where('appointment_date', today()->toDateString())
            ->get();

        return view('appointments.queue', [
            'waiting' => $today->filter->hasArrived()->sortBy('queue_number'),
            'expected' => $today->filter->isOpen()->sortBy('start_time'),
            'done' => $today->where('appointment_status', 'completed')->count(),
        ]);
    }

    public function store(Appointment $appointment)
    {
        $today = today()->toDateString();

        // Only one check-in runs at a time, so two staff never give out the same number.
        $checkedIn = Cache::store('file')->lock("check-in-$today", 10)->block(5, function () use ($appointment, $today) {
            $appointment->refresh();

            if (! $appointment->canCheckIn()) {
                return false;
            }

            // Numbers restart every day and are shared by all doctors.
            $last = Appointment::where('appointment_date', $today)->max('queue_number');

            return $appointment->update([
                'queue_number' => (int) $last + 1,
                'appointment_status' => 'checked_in',
                'checked_in_at' => now(),
                'checked_in_by' => (string) Auth::id(),
            ]);
        });

        if (! $checkedIn) {
            return back()->withErrors(['appointment_status' => 'Only a scheduled or rescheduled appointment for today can be checked in.']);
        }

        // The layout shows "success"; the pages below show the queue number pop-up.
        return back()
            ->with('success', "{$appointment->patient_name} is checked in.")
            ->with('checked_in_id', (string) $appointment->id);
    }

    // Small page for printing the queue number.
    public function slip(Appointment $appointment)
    {
        abort_unless($appointment->checked_in_at, 404);

        return view('appointments.slip', compact('appointment'));
    }
}
