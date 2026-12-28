<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\DoctorService;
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
            $query->whereIn('id', $this->doctorIdsOn($day));
        }

        $doctors = $query->orderBy('last_name')->paginate(10)->withQueryString();

        $onDuty = Doctor::where('doctors_status', 'active')
            ->whereIn('id', $this->doctorIdsOn(now()->format('l')))
            ->get();

        return view('doctors.index', ['doctors' => $doctors, 'onDuty' => $onDuty, 'days' => self::DAYS]);
    }

    private function doctorIdsOn(string $day): array
    {
        return DoctorService::where('day_of_week', $day)->where('scope', '!=', 'removed')->pluck('doctor_id')->unique()->values()->all();
    }

    public function create()
    {
        return view('doctors.create', ['doctor' => new Doctor(['doctors_status' => 'active'])]);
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
        $services = Service::where('service_status', 'active')->orderBy('service_name')->get();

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
        $active = $doctor->doctors_status !== 'active';
        $doctor->update(['doctors_status' => $active ? 'active' : 'inactive']);
        DoctorService::where('doctor_id', $doctor->id)->update(['availability_status' => $active ? 'active' : 'inactive']);

        return back()->with('success', "{$doctor->full_name} is now {$doctor->doctors_status}.");
    }

    public function uploadPhoto(Request $request, string $id)
    {
        $request->validate([
            'profile_image' => ['required', 'image', 'max:2048'],
        ]);

        $doctor = Doctor::findOrFail($id);
        $file = $request->file('profile_image');
        $filename = $doctor->id . '_' . time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/doctors'), $filename);

        $doctor->update([
            'profile_image' => '/uploads/doctors/' . $filename,
        ]);

        return back()->with('success', 'Profile photo updated!');
    }

    public function destroy(Doctor $doctor)
    {
        if (class_exists(Appointment::class) && $doctor->appointments()->exists()) {
            return back()->withErrors("{$doctor->full_name} has appointments. Set the doctor to Inactive instead.");
        }

        $name = $doctor->full_name;
        DoctorService::where('doctor_id', $doctor->id)->delete();
        $doctor->delete();

        return redirect()->route('doctors.index')->with('success', "$name deleted.");
    }

    private function validated(Request $request, Doctor $doctor): array
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:50'],
            'last_name' => ['required', 'string', 'max:50'],
            'specialization' => ['required', 'string', 'max:100'],
            'phone_num' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:100', function ($attribute, $value, $fail) use ($doctor) {
                $other = Doctor::where('email', $value)->first();

                if ($other && $other->id !== $doctor->id) {
                    $fail('This email is already used by another doctor.');
                }
            }],
            'consultation_fee' => ['nullable', 'numeric', 'min:0', 'max:99999999'],
            'doctors_status' => ['required', Rule::in(['active', 'inactive', 'on_break', 'on_leave'])],
        ]);

        // Form values arrive as text, so store the fee as a number.
        $data['consultation_fee'] = (float) ($data['consultation_fee'] ?? 0);

        return $data;
    }
}