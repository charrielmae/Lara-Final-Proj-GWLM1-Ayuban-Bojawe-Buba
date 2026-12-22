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

        $doctorSchedules = DoctorService::with(['doctor', 'service'])
            ->orderBy('day_of_week')
            ->get();

        $transactions = AvailedService::with(['appointment.user', 'appointment.doctor', 'doctorService.service'])
            ->get();

        return view('staff.index', compact('appointments', 'doctors', 'doctorSchedules', 'transactions'));
    }

    public function updateQueue(Request $request, string $id)
    {
        $data = $request->validate([
            'queue_number' => ['required', 'integer', 'min:1'],
            'priority_number' => ['required', 'integer', 'min:1'],
        ]);

        $appointment = Appointment::findOrFail($id);
        $appointment->update([
            'queue_number' => (int) $data['queue_number'],
            'priority_number' => (int) $data['priority_number'],
        ]);

        return redirect()->route('staff.index')->with('success', 'Queue & priority number updated.');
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
