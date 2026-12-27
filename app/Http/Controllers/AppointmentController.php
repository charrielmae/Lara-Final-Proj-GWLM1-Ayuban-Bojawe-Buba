<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\AvailedService;
use App\Models\Doctor;
use App\Models\DoctorService;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AppointmentController extends Controller
{
    public function index()
    {
        $dayOfWeek = \Carbon\Carbon::parse($data['appointment_date'])->dayOfWeek; // 0 = Sun, 6 = Sat
        $start = $data['start_time'];
        $end = $data['end_time'];

        if ($start >= $end) {
            return back()->withErrors(['end_time' => 'End time must be after start time.'])->withInput();
        }

        if ($dayOfWeek === 0) {
            return back()->withErrors(['appointment_date' => 'The clinic is closed on Sundays.'])->withInput();
        }

        $inMorning = ($start >= '08:00' && $end <= '11:30');
        $inAfternoon = ($start >= '13:00' && $end <= '16:30');

        if ($dayOfWeek === 6 && !$inMorning) {
            return back()->withErrors([
                'start_time' => 'Saturday appointments are only available from 8:00 AM to 11:30 AM.',
            ])->withInput();
        }

        if ($dayOfWeek >= 1 && $dayOfWeek <= 5 && !$inMorning && !$inAfternoon) {
            return back()->withErrors([
                'start_time' => 'Weekday appointments are only available from 8:00 AM – 11:30 AM or 1:00 PM – 4:30 PM.',
            ])->withInput();
        }

        $user = Auth::user();

        $bookedToday = Appointment::where('doctor_id', $data['doctor_id'])
            ->where('appointment_date', $data['appointment_date'])
            ->where('appointment_status', '!=', 'cancelled')
            ->count();

        if ($bookedToday >= 20) {
            return back()->withErrors([
                'appointment_date' => 'This doctor has reached the maximum of 20 booked appointments for this date.',
            ])->withInput();
        }

        $appointments = $user->role === 'admin'
            ? Appointment::with(['user', 'doctor', 'availedServices.doctorService.service'])
                ->orderBy('appointment_date', 'desc')
                ->get()
            : Appointment::with(['user', 'doctor', 'availedServices.doctorService.service'])
                ->where('user_id', (string) $user->id)
                ->orderBy('appointment_date', 'desc')
                ->get();

        $doctors = Doctor::where('doctors_status', 'active')->orderBy('last_name')->get();
        $services = Service::where('service_status', 'active')->orderBy('service_name')->get();
        $doctorServices = DoctorService::with(['doctor', 'service'])->get();

        $today = now()->toDateString();
        $doctorSlots = [];
        foreach ($doctors as $doc) {
            $approved = Appointment::where('doctor_id', (string) $doc->id)
                ->where('appointment_date', $today)
                ->whereIn('appointment_status', ['scheduled', 'waiting', 'priority_waiting', 'in_consultation', 'completed'])
                ->count();
            $doctorSlots[(string) $doc->id] = max(0, 20 - $approved);
        }

        return view('appointments.index', compact('appointments', 'doctors', 'services', 'doctorServices', 'doctorSlots'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'doctor_id' => ['required', 'string'],
            'doctor_services_id' => ['nullable', 'string'],
            'appointment_date' => ['required', 'date'],
            'start_time' => ['required', 'string'],
            'end_time' => ['required', 'string'],
            'priority_number' => ['nullable', 'integer', 'min:1'],
            'remarks' => ['nullable', 'string'],
            'quantity' => ['nullable', 'integer', 'min:1'],
            'price_at_booking' => ['nullable', 'numeric', 'min:0'],
        ]);

        $dayOfWeek = \Carbon\Carbon::parse($data['appointment_date'])->dayOfWeek; // 0 = Sun, 6 = Sat
        $start = $data['start_time'];
        $end = $data['end_time'];

        if ($start >= $end) {
            return back()->withErrors(['end_time' => 'End time must be after start time.'])->withInput();
        }

        if ($dayOfWeek === 0) {
            return back()->withErrors(['appointment_date' => 'The clinic is closed on Sundays.'])->withInput();
        }

        $inMorning = ($start >= '08:00' && $end <= '11:30');
        $inAfternoon = ($start >= '13:00' && $end <= '16:30');

        if ($dayOfWeek === 6 && !$inMorning) {
            return back()->withErrors([
                'start_time' => 'Saturday appointments are only available from 8:00 AM to 11:30 AM.',
            ])->withInput();
        }

        if ($dayOfWeek >= 1 && $dayOfWeek <= 5 && !$inMorning && !$inAfternoon) {
            return back()->withErrors([
                'start_time' => 'Weekday appointments are only available from 8:00 AM – 11:30 AM or 1:00 PM – 4:30 PM.',
            ])->withInput();
        }

        $user = Auth::user();

        $bookedToday = Appointment::where('doctor_id', $data['doctor_id'])
            ->where('appointment_date', $data['appointment_date'])
            ->where('appointment_status', '!=', 'cancelled')
            ->count();

        if ($bookedToday >= 20) {
            return back()->withErrors([
                'appointment_date' => 'This doctor has reached the maximum of 20 booked appointments for this date.',
            ])->withInput();
        }

        $nextQueue = Appointment::where('appointment_date', $data['appointment_date'])
            ->where('doctor_id', $data['doctor_id'])
            ->count() + 1;

        $appointment = Appointment::create([
            'user_id' => (string) $user->id,
            'doctor_id' => $data['doctor_id'],
            'appointment_date' => $data['appointment_date'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'queue_number' => $nextQueue,
            'priority_number' => $data['priority_number'] ?? $nextQueue,
            'appointment_status' => 'pending',
            'remarks' => $data['remarks'] ?? null,
            'reminder_status' => 'pending',
        ]);

        if (!empty($data['doctor_services_id'])) {
            AvailedService::create([
                'appointment_id' => (string) $appointment->id,
                'doctor_services_id' => $data['doctor_services_id'],
                'quantity' => $data['quantity'] ?? 1,
                'price_at_booking' => $data['price_at_booking'] ?? 0.00,
                'service_remarks' => $data['remarks'] ?? null,
            ]);
        }

        return redirect()->route('appointments.index')->with('success', 'Appointment booked!');
    }

    public function destroy(Request $request, string $id)
    {
        $request->validate([
            'password' => ['required', 'string'],
        ]);

        $appointment = Appointment::findOrFail($id);
        $dayOfWeek = \Carbon\Carbon::parse($data['appointment_date'])->dayOfWeek; // 0 = Sun, 6 = Sat
        $start = $data['start_time'];
        $end = $data['end_time'];

        if ($start >= $end) {
            return back()->withErrors(['end_time' => 'End time must be after start time.'])->withInput();
        }

        if ($dayOfWeek === 0) {
            return back()->withErrors(['appointment_date' => 'The clinic is closed on Sundays.'])->withInput();
        }

        $inMorning = ($start >= '08:00' && $end <= '11:30');
        $inAfternoon = ($start >= '13:00' && $end <= '16:30');

        if ($dayOfWeek === 6 && !$inMorning) {
            return back()->withErrors([
                'start_time' => 'Saturday appointments are only available from 8:00 AM to 11:30 AM.',
            ])->withInput();
        }

        if ($dayOfWeek >= 1 && $dayOfWeek <= 5 && !$inMorning && !$inAfternoon) {
            return back()->withErrors([
                'start_time' => 'Weekday appointments are only available from 8:00 AM – 11:30 AM or 1:00 PM – 4:30 PM.',
            ])->withInput();
        }

        $user = Auth::user();

        $bookedToday = Appointment::where('doctor_id', $data['doctor_id'])
            ->where('appointment_date', $data['appointment_date'])
            ->where('appointment_status', '!=', 'cancelled')
            ->count();

        if ($bookedToday >= 20) {
            return back()->withErrors([
                'appointment_date' => 'This doctor has reached the maximum of 20 booked appointments for this date.',
            ])->withInput();
        }

        if (!Hash::check($request->password, $user->getAuthPassword())) {
            return redirect()->route('appointments.index')
                ->withErrors(['password' => 'Incorrect password. Appointment was not cancelled.']);
        }

        if ($user->role === 'customer') {
            if ((string) $appointment->user_id !== (string) $user->id) {
                abort(403);
            }

            if (!$appointment->created_at || $appointment->created_at->diffInMinutes(now()) > 30) {
                return redirect()->route('appointments.index')
                    ->withErrors(['cancel' => 'Customers can only cancel a booking within 30 minutes of creating it.']);
            }
        }

        if ($user->role === 'admin' || $user->role === 'staff' || (string) $appointment->user_id === (string) $user->id) {
            AvailedService::where('appointment_id', (string) $appointment->id)->delete();
            $appointment->delete();
        }

        return redirect()->route('appointments.index')->with('success', 'Appointment removed.');
    }
}
