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
    // One card on the doctor's page: the days this doctor does one service.
    public function store(Request $request, Doctor $doctor)
    {
        $data = $request->validate([
            'service_id' => ['required', function ($attribute, $value, $fail) {
                if (! Service::find($value)) {
                    $fail('Choose a service from the list.');
                }
            }],
            'remove' => ['nullable', 'boolean'],
            'days' => ['required_without:remove', 'array'],
            'days.*' => [Rule::in(DoctorController::DAYS)],
        ], [
            'days.required_without' => 'Tick at least one day, or press Remove.',
        ]);

        $days = $request->boolean('remove') ? [] : $data['days'];
        $rows = DoctorService::where('doctor_id', $doctor->id)->where('service_id', $data['service_id'])->get();

        foreach ($rows as $row) {
            if (! in_array($row->day_of_week, $days, true)) {
                $this->drop($row);
            }
        }

        $status = $doctor->doctors_status === 'active' ? 'active' : 'inactive';

        foreach ($days as $day) {
            $row = $rows->firstWhere('day_of_week', $day);

            if (! $row) {
                DoctorService::create([
                    'doctor_id' => $doctor->id,
                    'service_id' => $data['service_id'],
                    'day_of_week' => $day,
                    'avail_start_time' => '08:00',
                    'avail_end_time' => $day === 'Saturday' ? '12:00' : '17:00',
                    'slot_interval_time' => 30,
                    'availability_status' => $status,
                ]);
            } elseif ($row->scope === 'removed') {
                $row->update(['scope' => null, 'availability_status' => $status]);
            }
        }

        return back()->with('success', $days ? 'Days saved.' : 'Service removed from this doctor.');
    }

    public function destroy(DoctorService $doctorService)
    {
        $this->drop($doctorService);

        return back()->with('success', 'Schedule removed.');
    }

    // A booked row is kept but switched off, so old appointments still show their service.
    private function drop(DoctorService $row): void
    {
        if (class_exists(AvailedService::class) && AvailedService::where('doctor_services_id', $row->id)->exists()) {
            $row->update(['scope' => 'removed', 'availability_status' => 'inactive']);
        } else {
            $row->delete();
        }
    }
}
