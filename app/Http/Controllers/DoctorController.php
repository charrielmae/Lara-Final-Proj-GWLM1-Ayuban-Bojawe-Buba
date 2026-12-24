<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DoctorController extends Controller
{
    public const DAYS = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

    public function index(Request $request)
    {
        $search = trim((string) $request->query('search'));
        $day = $request->query('day');

        $query = Doctor::with('doctorServices');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%$search%")
                    ->orWhere('last_name', 'like', "%$search%")
                    ->orWhere('specialization', 'like', "%$search%");
            });
        }

        if ($day) {
            $query->whereHas('doctorServices', fn ($q) => $q->where('day_of_week', $day));
        }

        $doctors = $query->orderBy('last_name')->paginate(10)->withQueryString();

        $onDuty = Doctor::where('doctors_status', 'Active')
            ->whereHas('doctorServices', fn ($q) => $q->where('day_of_week', now()->format('l')))
            ->get();

        return view('doctors.index', ['doctors' => $doctors, 'onDuty' => $onDuty, 'days' => self::DAYS]);
    }

    public function create()
    {
        return view('doctors.create', ['doctor' => new Doctor(['doctors_status' => 'Active'])]);
    }

    public function store(Request $request)
    {
        $doctor = Doctor::create($this->validated($request, new Doctor));

        return redirect()->route('doctors.show', $doctor)
            ->with('success', "{$doctor->full_name} added. Now add a schedule.");
    }

    public function show(Doctor $doctor)
    {
        $doctor->load('doctorServices.service');
        $services = Service::where('service_status', 'Active')->orderBy('service_name')->get();

        return view('doctors.show', ['doctor' => $doctor, 'services' => $services, 'days' => self::DAYS]);
    }

    public function edit(Doctor $doctor)
    {
        return view('doctors.edit', compact('doctor'));
    }

    public function update(Request $request, Doctor $doctor)
    {
        $doctor->update($this->validated($request, $doctor));

        return redirect()->route('doctors.index')->with('success', "{$doctor->full_name} updated.");
    }

    // The Active switch on the list page.
    public function toggle(Doctor $doctor)
    {
        $active = $doctor->doctors_status !== 'Active';
        $doctor->update(['doctors_status' => $active ? 'Active' : 'Inactive']);
        $doctor->doctorServices()->update(['availability_status' => $active ? 'Available' : 'Unavailable']);

        return back()->with('success', "{$doctor->full_name} is now {$doctor->doctors_status}.");
    }

    public function destroy(Doctor $doctor)
    {
        if (class_exists(Appointment::class) && $doctor->appointments()->exists()) {
            return back()->withErrors("{$doctor->full_name} has appointments. Set the doctor to Inactive instead.");
        }

        $name = $doctor->full_name;
        $doctor->delete();

        return redirect()->route('doctors.index')->with('success', "$name deleted.");
    }

    private function validated(Request $request, Doctor $doctor): array
    {
        return $request->validate([
            'first_name' => ['required', 'string', 'max:50'],
            'last_name' => ['required', 'string', 'max:50'],
            'specialization' => ['required', 'string', 'max:100'],
            'phone_num' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:100', Rule::unique('doctors', 'email')->ignore($doctor->doctor_id, 'doctor_id')],
            'consultation_fee' => ['required', 'numeric', 'min:0', 'max:99999999'],
            'doctors_status' => ['required', Rule::in(['Active', 'Inactive'])],
        ]);
    }
}
