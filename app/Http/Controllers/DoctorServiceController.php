<?php

namespace App\Http\Controllers;

use App\Models\DoctorService;
use Illuminate\Http\Request;

class DoctorServiceController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'doctor_id' => ['required', 'string'],
            'service_id' => ['required', 'string'],
            'scope' => ['nullable', 'string', 'max:50'],
            'day_of_week' => ['nullable', 'string', 'max:20'],
            'avail_start_time' => ['nullable', 'string'],
            'avail_end_time' => ['nullable', 'string'],
            'slot_interval_time' => ['nullable', 'integer', 'min:5'],
            'availability_status' => ['nullable', 'string', 'max:50'],
        ]);

        $data['availability_status'] = $data['availability_status'] ?? 'available';

        DoctorService::create($data);

        return back()->with('success', 'Doctor service schedule added!');
    }

    public function destroy(string $id)
    {
        DoctorService::findOrFail($id)->delete();

        return back()->with('success', 'Doctor service schedule removed.');
    }
}
