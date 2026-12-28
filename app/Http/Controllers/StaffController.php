<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\AvailedService;
use App\Models\Doctor;
use App\Models\DoctorService;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with(['user', 'doctor', 'availedServices.doctorService.service'])
            ->orderBy('appointment_date', 'desc')
            ->orderBy('priority_number', 'asc')
            ->orderBy('queue_number', 'asc')
            ->get();

        $doctors = Doctor::with('doctorServices.service')
            ->orderBy('last_name')
            ->get();

        $dayOrder = ['Monday' => 1, 'Tuesday' => 2, 'Wednesday' => 3, 'Thursday' => 4, 'Friday' => 5, 'Saturday' => 6, 'Sunday' => 7];
        $doctorSchedules = DoctorService::with(['doctor', 'service'])
            ->get()
            ->sortBy(fn ($s) => $dayOrder[$s->day_of_week] ?? 99)
            ->values();

        $transactions = AvailedService::with(['appointment.user', 'appointment.doctor', 'doctorService.service'])
            ->get();

        $today = now()->toDateString();
        $doctorSlots = [];
        foreach ($doctors as $doc) {
            $approved = Appointment::where('doctor_id', (string) $doc->id)
                ->where('appointment_date', $today)
                ->whereIn('appointment_status', ['scheduled', 'waiting', 'priority_waiting', 'in_consultation', 'completed'])
                ->count();
            $doctorSlots[(string) $doc->id] = max(0, 20 - $approved);
        }

        return view('staff.index', compact('appointments', 'doctors', 'doctorSchedules', 'transactions', 'doctorSlots'));
    }

    public function updateQueue(Request $request, string $id)
    {
        $data = $request->validate([
            'queue_number' => ['required', 'integer', 'min:1'],
            'priority_number' => ['required', 'integer', 'min:0'],
        ]);

        $appointment = Appointment::findOrFail($id);
        $appointment->update([
            'queue_number' => (int) $data['queue_number'],
            'priority_number' => (int) $data['priority_number'],
        ]);

        return redirect()->route('staff.index')->with('success', 'Queue & priority number updated.');
    }

    public function approveAppointment(string $id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->update(['appointment_status' => 'scheduled']);

        return redirect()->route('staff.index')->with('success', 'Appointment approved.');
    }

    public function cancelNoShow(string $id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->update([
            'appointment_status' => 'cancelled',
            'remarks' => trim(($appointment->remarks ? $appointment->remarks . ' | ' : '') . 'Cancelled: Did not attend on given time'),
        ]);

        return redirect()->route('staff.index')->with('success', 'Appointment cancelled (no-show).');
    }
}
