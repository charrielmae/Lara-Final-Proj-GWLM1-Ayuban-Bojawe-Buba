<?php

namespace App\Http\Controllers;

use App\Models\AvailedService;
use Illuminate\Http\Request;

class AvailedServiceController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'appointment_id' => ['required', 'string'],
            'doctor_services_id' => ['required', 'string'],
            'quantity' => ['required', 'integer', 'min:1'],
            'price_at_booking' => ['required', 'numeric', 'min:0'],
            'service_remarks' => ['nullable', 'string'],
        ]);

        AvailedService::create($data);

        return back()->with('success', 'Service added to appointment!');
    }

    public function destroy(string $id)
    {
        AvailedService::findOrFail($id)->delete();

        return back()->with('success', 'Availed service removed.');
    }
}
