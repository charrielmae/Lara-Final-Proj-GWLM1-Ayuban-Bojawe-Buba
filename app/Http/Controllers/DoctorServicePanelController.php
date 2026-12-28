<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\DoctorService;
use Illuminate\Http\Request;

class DoctorServicePanelController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $doctor = Doctor::where('email', $user->email)->first();

        $doctorServices = $doctor
            ? DoctorService::with('service')->where('doctor_id', (string) $doctor->id)->get()
            : collect();

        $services = $doctorServices
            ->filter(fn ($ds) => $ds->service !== null)
            ->map(function ($ds) {
                $svc = $ds->service;
                $days = $ds->available_days ?? ($ds->day_of_week ? [substr($ds->day_of_week, 0, 3)] : []);

                return [
                    'id' => (string) $ds->id,
                    'name' => $svc->service_name ?? $svc->name ?? 'Service',
                    'category' => $svc->category ?? 'General',
                    'price' => (float) ($svc->price ?? $ds->price ?? 0),
                    'duration_minutes' => (int) ($svc->duration_minutes ?? 15),
                    'turnaround_time' => $svc->turnaround_time ?? 'Same Day',
                    'sample_type' => $svc->sample_type ?? 'Standard',
                    'preparation' => $svc->preparation ?? 'No Fasting',
                    'description' => $svc->description ?? '',
                    'is_active' => ($ds->availability_status ?? 'active') === 'active',
                    'available_days' => is_array($days) ? $days : [],
                    'max_slots_per_day' => (int) ($ds->max_slots_per_day ?? 20),
                    'shift_notes' => $ds->shift_notes ?? '',
                ];
            })
            ->sortBy('name')
            ->values();

        $categories = $services->pluck('category')->unique()->values();
        $todayShort = now()->format('D');

        return view('doctor.services.index', compact('doctor', 'services', 'categories', 'todayShort'));
    }

    public function update(Request $request, DoctorService $doctorService)
    {
        $validated = $request->validate([
            'is_active' => 'required|boolean',
            'available_days' => 'nullable|array',
            'available_days.*' => 'in:Mon,Tue,Wed,Thu,Fri,Sat,Sun',
            'max_slots_per_day' => 'required|integer|min:1|max:200',
            'shift_notes' => 'nullable|string|max:500',
        ]);

        $doctorService->update([
            'availability_status' => $validated['is_active'] ? 'active' : 'inactive',
            'available_days' => $validated['available_days'] ?? [],
            'max_slots_per_day' => (int) $validated['max_slots_per_day'],
            'shift_notes' => $validated['shift_notes'] ?? '',
        ]);

        $name = $doctorService->service?->service_name ?? 'Service';

        return back()->with('success', "{$name} availability updated.");
    }

    public function toggle(DoctorService $doctorService)
    {
        $newState = ($doctorService->availability_status ?? 'active') !== 'active';
        $doctorService->update(['availability_status' => $newState ? 'active' : 'inactive']);

        return response()->json(['is_active' => $newState]);
    }
}
