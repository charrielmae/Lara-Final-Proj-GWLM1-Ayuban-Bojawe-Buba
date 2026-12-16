<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::orderBy('name')->get();
        return view('doctors.index', compact('doctors'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'specialty' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'schedule' => ['nullable', 'string', 'max:255'],
        ]);

        Doctor::create($data);

        return redirect()->route('doctors.index')->with('success', 'Doctor added!');
    }

    public function destroy(string $id)
    {
        Doctor::findOrFail($id)->delete();

        return redirect()->route('doctors.index')->with('success', 'Doctor removed.');
    }
}
