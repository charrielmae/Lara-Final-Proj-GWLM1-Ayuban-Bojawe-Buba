<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\DoctorLeave;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DoctorCalendarController extends Controller
{
    public function index(Request $request)
    {
        $doctorId = (string) Auth::id();
        $year = (int) $request->query('year', now()->year);
        $month = (int) $request->query('month', now()->month);

        $leaves = DoctorLeave::where('doctor_id', $doctorId)
            ->orderBy('leave_date')
            ->get()
            ->keyBy(fn ($item) => (string) $item->leave_date);

        $doctor = Doctor::where('email', Auth::user()->email)->first();
        $appointments = [];
        if ($doctor) {
            $appts = Appointment::with(['patient', 'availedServices.doctorService.service'])
                ->where('doctor_id', (string) $doctor->id)
                ->whereIn('appointment_status', ['scheduled', 'waiting', 'priority_waiting', 'in_consultation', 'completed'])
                ->get();

            foreach ($appts as $a) {
                $dateKey = (string) $a->appointment_date;
                $appointments[$dateKey][] = [
                    'time' => $a->start_time,
                    'patient' => trim(($a->patient?->first_name ?? '') . ' ' . ($a->patient?->last_name ?? '')) ?: 'Patient',
                    'test' => $a->availedServices->map(fn ($as) => $as->doctorService?->service?->service_name)->filter()->implode(', ') ?: 'Consultation',
                    'status' => ucwords(str_replace('_', ' ', $a->appointment_status ?? 'scheduled')),
                ];
            }
        }

        $monthPrefix = sprintf('%04d-%02d-', $year, $month);
        $stats = [
            'scheduled_month' => collect($appointments)->filter(fn ($v, $k) => str_starts_with($k, $monthPrefix))->flatten(1)->count(),
            'days_off_month' => $leaves->filter(fn ($l) => str_starts_with((string) $l->leave_date, $monthPrefix))->count(),
            'remaining_credits' => max(0, 15 - $leaves->count()),
        ];

        return view('doctor.calendar', compact('doctor', 'leaves', 'appointments', 'stats', 'year', 'month'));
    }

    public function save(Request $request)
    {
        $validated = $request->validate([
            'leave_date' => 'required|date_format:Y-m-d',
            'status' => 'required|in:duty,half,leave',
            'reliever_name' => 'nullable|string|max:120',
            'remarks' => 'nullable|string|max:500',
        ]);

        $doctorId = (string) Auth::id();

        if ($validated['status'] === 'duty') {
            DoctorLeave::where('doctor_id', $doctorId)
                ->where('leave_date', $validated['leave_date'])
                ->delete();

            return response()->json(['message' => 'Date reset to On Duty.']);
        }

        $record = DoctorLeave::updateOrCreate(
            [
                'doctor_id' => $doctorId,
                'leave_date' => $validated['leave_date'],
            ],
            [
                'status' => $validated['status'],
                'reliever_name' => $validated['reliever_name'],
                'remarks' => $validated['remarks'] ?: ($validated['status'] === 'leave' ? 'On Leave' : 'Half-Day'),
            ]
        );

        return response()->json([
            'message' => 'Schedule updated successfully.',
            'data' => $record,
        ]);
    }

    public function destroy(string $date)
    {
        DoctorLeave::where('doctor_id', (string) Auth::id())
            ->where('leave_date', $date)
            ->delete();

        return response()->json(['message' => 'Leave removed.']);
    }
}
