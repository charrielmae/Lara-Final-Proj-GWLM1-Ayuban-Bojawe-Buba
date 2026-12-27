<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search'));
        $sex = $request->query('sex');
        $direction = $request->query('sort') === 'oldest' ? 'asc' : 'desc';

        $perPage = (int) $request->query('per_page', 10);
        $perPage = in_array($perPage, [10, 25, 50, 100], true) ? $perPage : 10;

        $query = Patient::query();

        // Every word typed must match a name, the code or the contact number.
        foreach (preg_split('/[\s,]+/', $search, -1, PREG_SPLIT_NO_EMPTY) as $word) {
            $query->where(function ($q) use ($word) {
                $q->where('first_name', 'like', "%$word%")
                    ->orWhere('last_name', 'like', "%$word%")
                    ->orWhere('patient_code', 'like', "%$word%")
                    ->orWhere('contact_number', 'like', "%$word%");
            });
        }

        if ($sex) {
            $query->where('sex', $sex);
        }

        $patients = $query->orderBy('id', $direction)->paginate($perPage)->withQueryString();

        // MongoDB has no withCount, so count for the rows on this page.
        $patients->getCollection()->each(
            fn ($patient) => $patient->appointments_count = $patient->appointments()->count()
        );

        return view('patients.index', compact('patients'));
    }

    public function create()
    {
        return view('patients.create', ['patient' => new Patient]);
    }

    public function store(Request $request)
    {
        $patient = Patient::create($this->validated($request));

        return redirect()->route('patients.index')
            ->with('success', "Patient {$patient->patient_code} added.");
    }

    public function show(Patient $patient)
    {
        return view('patients.show', compact('patient'));
    }

    public function edit(Patient $patient)
    {
        return view('patients.edit', compact('patient'));
    }

    public function update(Request $request, Patient $patient)
    {
        $patient->update($this->validated($request));

        return redirect()->route('patients.index')
            ->with('success', "Patient {$patient->patient_code} updated.");
    }

    public function destroy(Patient $patient)
    {
        $code = $patient->patient_code;
        // MongoDB has no cascade, so remove the patient's appointments here.
        Appointment::where('patient_id', $patient->id)->delete();
        $patient->delete();

        return redirect()->route('patients.index')
            ->with('success', "Patient $code deleted.");
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'first_name' => ['required', 'string', 'max:50'],
            'last_name' => ['required', 'string', 'max:50'],
            'birth_date' => ['required', 'date', 'before_or_equal:today'],
            'sex' => ['required', Rule::in(['Male', 'Female'])],
            'contact_number' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:100'],
            'address' => ['required', 'string', 'max:255'],
            'emergency_contact_name' => ['nullable', 'string', 'max:100'],
            'emergency_contact_number' => ['nullable', 'string', 'max:20'],
            'medical_notes' => ['nullable', 'string'],
        ]);
    }
}
