<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\AvailedService;
use App\Models\DoctorService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

// Run after AppointmentSeeder.
class AvailedServiceSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Appointment::whereNotNull('appointment_code')->orderBy('appointment_code')->get() as $appointment) {
            if ($appointment->availedServices()->exists()) {
                continue;
            }

            // The same schedule AppointmentSeeder used to set the end time.
            $booked = AppointmentSeeder::schedulesFor(Carbon::parse($appointment->appointment_date))
                ->firstWhere('doctor_id', $appointment->doctor_id);

            if (! $booked) {
                continue;
            }

            $this->add($appointment, $booked);

            // Finished visits also have one extra service the doctor requested.
            if ($appointment->appointment_status === 'completed') {
                $extra = DoctorService::with('service')
                    ->where('doctor_id', $appointment->doctor_id)
                    ->where('service_id', '!=', $booked->service_id)
                    ->first();

                if ($extra) {
                    $this->add($appointment, $extra, 'Requested during the visit');
                }
            }
        }
    }

    private function add(Appointment $appointment, DoctorService $schedule, ?string $remarks = null): void
    {
        AvailedService::create([
            'appointment_id' => (string) $appointment->id,
            'doctor_services_id' => (string) $schedule->id,
            'quantity' => 1,
            'price_at_booking' => (float) ($schedule->service->default_price ?? 0),
            'service_remarks' => $remarks,
        ]);
    }
}
