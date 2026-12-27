<?php

namespace App\Http\Controllers;

use App\Models\Appointment;

// Reminders are simulated: nothing is sent by SMS or email.
// The system only records that a reminder was sent, and when.
class ReminderController extends Controller
{
    public function index()
    {
        return view('reminders.index', [
            'appointments' => $this->tomorrow()->with(['user', 'patient', 'doctor'])->orderBy('start_time')->get(),
        ]);
    }

    // Send or resend one reminder.
    public function send(Appointment $appointment)
    {
        if (! $appointment->isOpen() || $appointment->appointment_date !== today()->addDay()->toDateString()) {
            return back()->withErrors(['reminder' => 'Reminders are only for tomorrow\'s scheduled appointments.']);
        }

        $again = $appointment->reminder_status === 'sent';
        $this->markSent($appointment);

        return back()->with('success', 'Reminder '.($again ? 'resent' : 'sent')." to {$appointment->patient_name} (simulated).");
    }

    // Send every reminder that has not been sent yet.
    public function sendAll()
    {
        $pending = $this->tomorrow()->where('reminder_status', '!=', 'sent')->get();
        $pending->each(fn ($appointment) => $this->markSent($appointment));

        return back()->with('success', $pending->isEmpty()
            ? 'All reminders for tomorrow were already sent.'
            : "{$pending->count()} reminder(s) sent (simulated).");
    }

    private function tomorrow()
    {
        return Appointment::where('appointment_date', today()->addDay()->toDateString())
            ->whereIn('appointment_status', Appointment::OPEN);
    }

    private function markSent(Appointment $appointment): void
    {
        $appointment->update(['reminder_status' => 'sent', 'reminder_sent_at' => now()]);
    }
}
