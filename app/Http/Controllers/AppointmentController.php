<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $appointments = $user->role === 'admin'
            ? Appointment::orderBy('appointment_date', 'desc')->get()
            : Appointment::where('user_id', (string) $user->id)->orderBy('appointment_date', 'desc')->get();

        $doctors = Doctor::orderBy('name')->get();
        $services = Service::orderBy('name')->get();

        return view('appointments.index', compact('appointments', 'doctors', 'services'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'doctor_id' => ['required', 'string'],
            'service_id' => ['required', 'string'],
            'appointment_date' => ['required', 'string'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $user = Auth::user();
        $doctor = Doctor::find($data['doctor_id']);
        $service = Service::find($data['service_id']);

        Appointment::create([
            'user_id' => (string) $user->id,
            'patient_name' => trim($user->first_name . ' ' . $user->last_name),
            'doctor_id' => $data['doctor_id'],
            'doctor_name' => $doctor?->name ?? 'Assigned Doctor',
            'service_id' => $data['service_id'],
            'service_name' => $service?->name ?? 'General Consultation',
            'appointment_date' => $data['appointment_date'],
            'status' => 'pending',
            'notes' => $data['notes'] ?? '',
        ]);

        return redirect()->route('appointments.index')->with('success', 'Appointment booked!');
    }

    public function destroy(string $id)
    {
        $appointment = Appointment::findOrFail($id);
        $user = Auth::user();

        if ($user->role === 'admin' || (string) $appointment->user_id === (string) $user->id) {
            $appointment->delete();
        }

        return redirect()->route('appointments.index')->with('success', 'Appointment removed.');
    }
}
