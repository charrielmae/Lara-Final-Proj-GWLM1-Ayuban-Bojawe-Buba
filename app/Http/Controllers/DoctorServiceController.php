<?php

namespace App\Http\Controllers;

use App\Models\AvailedService;
use App\Models\Doctor;
use App\Models\DoctorService;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DoctorServiceController extends Controller
{
    // Saves one row per ticked day. Saving the same service and day again updates it.
    public function store(Request $request, Doctor $doctor)
    {
        $data = $request->validate([
            'service_id' => ['required', function ($attribute, $value, $fail) {
                if (! Service::find($value)) {
                    $fail('Choose a service from the list.');
                }
            }],
            'days' => ['required', 'array'],
            'days.*' => [Rule::in(DoctorController::DAYS)],
            'avail_start_time' => ['required', 'date_format:H:i'],
            'avail_end_time' => ['required', 'date_format:H:i', 'after:avail_start_time'],
            'slot_interval_time' => ['required', 'integer', 'min:5', 'max:240'],
        ]);

        foreach ($data['days'] as $day) {
            DoctorService::updateOrCreate(
                ['doctor_id' => $doctor->id, 'service_id' => $data['service_id'], 'day_of_week' => $day],
                [
                    'avail_start_time' => $data['avail_start_time'],
                    'avail_end_time' => $data['avail_end_time'],
                    'slot_interval_time' => (int) $data['slot_interval_time'],
                    'availability_status' => $doctor->doctors_status === 'active' ? 'active' : 'inactive',
                ]
            );
        }

        return back()->with('success', 'Schedule saved.');
    }

    public function destroy(DoctorService $doctorService)
    {
        if (class_exists(AvailedService::class)
            && AvailedService::where('doctor_services_id', $doctorService->id)->exists()) {
            return back()->withErrors('This schedule has bookings, so it cannot be removed.');
        }

        $doctorService->delete();

        return back()->with('success', 'Schedule removed.');
    }
}
