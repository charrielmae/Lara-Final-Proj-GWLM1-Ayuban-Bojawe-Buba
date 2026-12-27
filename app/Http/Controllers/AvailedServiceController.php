<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\AvailedService;
use App\Support\AppointmentBooking;
use Illuminate\Http\Request;

// Extra services requested while the patient is already at the clinic.
// Services chosen at booking are saved by AppointmentBooking.
class AvailedServiceController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'appointment_id' => ['required', 'string'],
            'doctor_services_id' => ['required', 'string'],
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
            'service_remarks' => ['nullable', 'string', 'max:255'],
        ], [], ['doctor_services_id' => 'service']);

        $appointment = Appointment::findOrFail($data['appointment_id']);

        if (! $appointment->hasArrived()) {
            return back()->withErrors(['doctor_services_id' => 'Services can be added only after check-in.']);
        }

        // The service must be one that this appointment's doctor offers.
        $schedule = AppointmentBooking::schedulesOf($appointment->doctor_id)
            ->first(fn ($schedule) => (string) $schedule->id === $data['doctor_services_id']);

        if (! $schedule) {
            return back()->withErrors(['doctor_services_id' => 'This doctor does not offer that service.'])->withInput();
        }

        $already = $appointment->availedServices()->with('doctorService')->get()
            ->contains(fn ($availed) => $availed->doctorService?->service_id === $schedule->service_id);

        if ($already) {
            return back()->withErrors(['doctor_services_id' => 'That service is already on this appointment.'])->withInput();
        }

        // The price comes from the service record, never from the form.
        AvailedService::create([
            ...$data,
            'price_at_booking' => (float) ($schedule->service->default_price ?? 0),
        ]);

        return back()->with('success', "{$schedule->service->service_name} added to the appointment.");
    }

    public function destroy(AvailedService $availedService)
    {
        $availedService->delete();

        return back()->with('success', 'Service removed from the appointment.');
    }
}
