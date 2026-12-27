<?php

namespace App\Http\Controllers;

use App\Models\AvailedService;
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

        return view('services.index', compact('services'));
    }

    public function store(Request $request)
    {
        $service = Service::create($this->validated($request));

        return redirect()->route('services.index')->with('success', "{$service->service_name} added.");
    }

    public function edit(Service $service)
    {
        return view('services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $service->update($this->validated($request));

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
