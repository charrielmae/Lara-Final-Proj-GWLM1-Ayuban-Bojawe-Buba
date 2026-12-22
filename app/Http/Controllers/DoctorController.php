<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::orderBy('last_name')->get();
        return view('doctors.index', compact('doctors'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:50'],
            'last_name' => ['required', 'string', 'max:50'],
            'specialization' => ['required', 'string', 'max:100'],
            'phone_num' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:100'],
            'doctors_status' => ['nullable', 'string', 'max:50'],
            'doctors_calendar' => ['nullable', 'array'],
        ]);

        $data['doctors_status'] = $data['doctors_status'] ?? 'active';

        Doctor::create($data);

        return redirect()->route('doctors.index')->with('success', 'Doctor added!');
    }

    public function destroy(string $id)
    {
        Doctor::findOrFail($id)->delete();

        return redirect()->route('doctors.index')->with('success', 'Doctor removed.');
    }
}
