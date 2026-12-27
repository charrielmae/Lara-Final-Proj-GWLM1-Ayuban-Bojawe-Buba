<?php

namespace App\Http\Controllers;

use App\Models\AvailedService;
use App\Models\Doctor;
use App\Models\DoctorService;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search'));

        $services = Service::with('doctorServices.doctor')
            ->when($search !== '', fn ($q) => $q->where('service_name', 'like', "%$search%"))
            ->orderBy('service_name')
            ->paginate(10)
            ->withQueryString();

        $doctors = Doctor::orderBy('last_name')->get();

        return view('services.index', compact('services', 'doctors'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $doctorIds = $request->validate(
            ['doctor_ids' => ['required', 'array']],
            ['doctor_ids.required' => 'Choose at least one doctor for this service.'],
        )['doctor_ids'];

        $service = Service::create($data);
        $this->assignDoctors($service, $doctorIds);

        return redirect()->route('services.index')->with('success', "{$service->service_name} added.");
    }

    public function edit(Service $service)
    {
        $doctors = Doctor::orderBy('last_name')->get();

        return view('services.edit', compact('service', 'doctors'));
    }

    public function update(Request $request, Service $service)
    {
        $service->update($this->validated($request));
        $this->assignDoctors($service, (array) $request->input('doctor_ids', []));

        return redirect()->route('services.index')->with('success', "{$service->service_name} updated.");
    }

    public function destroy(Service $service)
    {
        $booked = class_exists(AvailedService::class)
            && AvailedService::whereIn('doctor_services_id', $service->doctorServices()->pluck('id')->all())->exists();

        if ($booked) {
            return back()->withErrors("{$service->service_name} has bookings. Set it to Inactive instead.");
        }

        $name = $service->service_name;
        DoctorService::where('service_id', $service->id)->delete();
        $service->delete();

        return redirect()->route('services.index')->with('success', "$name deleted.");
    }

    // A newly ticked doctor gets the regular clinic hours, Monday to Saturday.
    // A doctor who already has a schedule for this service keeps it.
    private function assignDoctors(Service $service, array $doctorIds): void
    {
        foreach (Doctor::orderBy('last_name')->get() as $doctor) {
            $rows = DoctorService::where('service_id', $service->id)->where('doctor_id', $doctor->id)->get();
            $status = $doctor->doctors_status === 'active' ? 'active' : 'inactive';

            if (in_array((string) $doctor->id, $doctorIds, true)) {
                // Bring back schedules that were kept only because they had bookings.
                $rows->where('scope', 'removed')->each->update(['scope' => null, 'availability_status' => $status]);

                if ($rows->isEmpty()) {
                    foreach (DoctorController::DAYS as $day) {
                        DoctorService::create([
                            'doctor_id' => $doctor->id,
                            'service_id' => $service->id,
                            'day_of_week' => $day,
                            'avail_start_time' => '08:00',
                            'avail_end_time' => $day === 'Saturday' ? '12:00' : '17:00',
                            'slot_interval_time' => 30,
                            'availability_status' => $status,
                        ]);
                    }
                }

                continue;
            }

            // Unticked: delete the schedule, but keep a booked one switched off.
            foreach ($rows as $row) {
                if (class_exists(AvailedService::class) && AvailedService::where('doctor_services_id', $row->id)->exists()) {
                    $row->update(['scope' => 'removed', 'availability_status' => 'inactive']);
                } else {
                    $row->delete();
                }
            }
        }
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'service_name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'duration_minutes' => ['required', 'integer', 'min:5', 'max:480'],
            'default_price' => ['required', 'numeric', 'min:0', 'max:99999999'],
            'service_status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        // Form values arrive as text, so store them as numbers.
        $data['duration_minutes'] = (int) $data['duration_minutes'];
        $data['default_price'] = (float) $data['default_price'];

        return $data;
    }
}
