<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\DoctorService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DoctorDashboardController extends Controller
{
    private function currentDoctor(): Doctor
    {
        return Doctor::where('email', auth()->user()->email)->firstOrFail();
    }

    public function index(Request $request)
    {
        $doctor = $this->currentDoctor();
        $today = Carbon::today()->toDateString();

        $appointments = Appointment::with(['patient', 'availedServices.doctorService.service'])
            ->where('doctor_id', (string) $doctor->id)
            ->where('appointment_date', $today)
            ->get()
            ->sortBy([
                fn ($a, $b) => ($a->priority_number ?? PHP_INT_MAX) <=> ($b->priority_number ?? PHP_INT_MAX),
                fn ($a, $b) => ($a->queue_number ?? PHP_INT_MAX) <=> ($b->queue_number ?? PHP_INT_MAX),
            ])
            ->values();

        $approvedCount = $appointments
            ->whereIn('appointment_status', ['scheduled', 'waiting', 'priority_waiting', 'in_consultation', 'completed'])
            ->count();
        $slotsLeft = max(0, 20 - $approvedCount);

        $stats = [
            'total' => $appointments->count(),
            'completed' => $appointments->where('appointment_status', 'completed')->count(),
            'waiting' => $appointments->whereIn('appointment_status', ['waiting', 'priority_waiting'])->count(),
            'scheduled' => $appointments->where('appointment_status', 'scheduled')->count(),
            'slots_left' => $slotsLeft,
        ];

        $nextInLine = $appointments
            ->whereIn('appointment_status', ['waiting', 'scheduled'])
            ->sortBy('queue_number')
            ->first();

        $priorityPatient = $appointments
            ->whereNotNull('priority_number')
            ->whereNotIn('appointment_status', ['completed', 'cancelled'])
            ->sortBy('priority_number')
            ->first();

        $doctorServices = $doctor->services()->with('service')->get();
        $leaveDates = $doctor->doctors_calendar['leave_dates'] ?? [];
        $leaveRemarks = $doctor->doctors_calendar['leave_remarks'] ?? [];

        return view('doctor.dashboard', compact(
            'doctor',
            'appointments',
            'stats',
            'nextInLine',
            'priorityPatient',
            'doctorServices',
            'leaveDates',
            'leaveRemarks',
            'today'
        ));
    }

    public function updateStatus(Request $request)
    {
        $request->validate([
            'doctors_status' => 'required|in:active,on_break,on_leave',
        ]);

        $doctor = $this->currentDoctor();
        $doctor->update(['doctors_status' => $request->doctors_status]);

        return back()->with('success', 'Status updated.');
    }

    public function updateAppointmentStatus(Request $request, Appointment $appointment)
    {
        $doctor = $this->currentDoctor();
        abort_if((string) $appointment->doctor_id !== (string) $doctor->id, 403);

        $request->validate([
            'appointment_status' => 'required|in:scheduled,waiting,priority_waiting,in_consultation,completed,cancelled',
        ]);

        $appointment->update(['appointment_status' => $request->appointment_status]);

        return back()->with('success', 'Appointment status updated.');
    }

    public function updateRemarks(Request $request, Appointment $appointment)
    {
        $doctor = $this->currentDoctor();
        abort_if((string) $appointment->doctor_id !== (string) $doctor->id, 403);

        $request->validate(['remarks' => 'nullable|string']);
        $appointment->update(['remarks' => $request->remarks]);

        return back()->with('success', 'Remarks saved.');
    }

    public function toggleLeaveDate(Request $request)
    {
        $request->validate([
            'date' => 'required|date_format:Y-m-d',
            'remark' => 'nullable|string|max:100',
        ]);

        $doctor = $this->currentDoctor();
        $calendar = $doctor->doctors_calendar ?? ['leave_dates' => [], 'leave_remarks' => []];
        $leaveDates = $calendar['leave_dates'] ?? [];
        $leaveRemarks = $calendar['leave_remarks'] ?? [];

        if (in_array($request->date, $leaveDates)) {
            $leaveDates = array_values(array_diff($leaveDates, [$request->date]));
            unset($leaveRemarks[$request->date]);
        } else {
            $leaveDates[] = $request->date;
            sort($leaveDates);
            $leaveRemarks[$request->date] = $request->remark ?: 'On Leave';
        }

        $calendar['leave_dates'] = $leaveDates;
        $calendar['leave_remarks'] = $leaveRemarks;
        $doctor->update(['doctors_calendar' => $calendar]);

        return back()->with('success', 'Calendar Updated');
    }

    public function toggleService(DoctorService $doctorService)
    {
        $doctor = $this->currentDoctor();
        abort_if((string) $doctorService->doctor_id !== (string) $doctor->id, 403);

        $newStatus = $doctorService->availability_status === 'active' ? 'inactive' : 'active';
        $doctorService->update(['availability_status' => $newStatus]);

        return back()->with('success', 'Service availability updated.');
    }
}
