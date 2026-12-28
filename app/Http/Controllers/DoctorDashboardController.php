<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\DoctorLeave;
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
            ->whereIn('appointment_status', ['scheduled', 'waiting', 'priority_waiting', 'ongoing', 'in_consultation', 'completed'])
            ->orderBy('appointment_date', 'asc')
            ->get()
            ->sortBy([
                fn ($a, $b) => ($a->priority_number ?? PHP_INT_MAX) <=> ($b->priority_number ?? PHP_INT_MAX),
                fn ($a, $b) => ($a->queue_number ?? PHP_INT_MAX) <=> ($b->queue_number ?? PHP_INT_MAX),
            ])
            ->values();

        $todayAppointments = $appointments
            ->filter(fn ($a) => (string) $a->appointment_date === $today);

        $approvedCount = $todayAppointments
            ->whereIn('appointment_status', ['scheduled', 'waiting', 'priority_waiting', 'ongoing', 'in_consultation', 'completed'])
            ->count();
        $slotsLeft = max(0, 20 - $approvedCount);

        $stats = [
            'total' => $todayAppointments->count(),
            'completed' => $todayAppointments->where('appointment_status', 'completed')->count(),
            'waiting' => $todayAppointments->whereIn('appointment_status', ['waiting', 'priority_waiting'])->count(),
            'scheduled' => $todayAppointments->where('appointment_status', 'scheduled')->count(),
            'slots_left' => $slotsLeft,
        ];

        $nextInLine = $todayAppointments
            ->whereIn('appointment_status', ['waiting', 'scheduled'])
            ->sortBy('queue_number')
            ->first();

        $priorityPatient = $todayAppointments
            ->where('priority_number', '>', 0)
            ->whereNotIn('appointment_status', ['completed', 'cancelled'])
            ->sortBy('priority_number')
            ->first();

        $doctorServices = $doctor->services()->with('service')->get();
        $doctorLeaves = DoctorLeave::where('doctor_id', (string) auth()->id())
            ->orderBy('leave_date')
            ->get();
        $leaveDates = $doctorLeaves->pluck('leave_date')->map(fn ($d) => (string) $d)->values()->all();
        $leaveRemarks = $doctorLeaves->mapWithKeys(fn ($l) => [(string) $l->leave_date => $l->remarks ?: 'On Leave'])->all();

        $bookedAppointments = $appointments
            ->filter(fn ($a) => empty($a->is_walk_in))
            ->values();

        $walkInAppointments = $appointments
            ->filter(fn ($a) => !empty($a->is_walk_in) || in_array($a->appointment_status, ['waiting', 'priority_waiting']))
            ->values();

        return view('doctor.dashboard', compact(
            'doctor',
            'appointments',
            'bookedAppointments',
            'walkInAppointments',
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
            'appointment_status' => 'required|in:scheduled,waiting,priority_waiting,ongoing,in_consultation,completed,cancelled',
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

        $doctorId = (string) auth()->id();
        $existing = DoctorLeave::where('doctor_id', $doctorId)
            ->where('leave_date', $request->date)
            ->first();

        if ($existing) {
            $existing->delete();
        } else {
            DoctorLeave::create([
                'doctor_id' => $doctorId,
                'leave_date' => $request->date,
                'status' => 'leave',
                'remarks' => $request->remark ?: 'On Leave',
            ]);
        }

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
