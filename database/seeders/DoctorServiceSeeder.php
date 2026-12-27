<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\DoctorService;
use App\Models\Service;
use Illuminate\Database\Seeder;

class DoctorServiceSeeder extends Seeder
{
    public function run(): void
    {
        // doctor last name => [services, days, start, end]
        $schedules = [
            'Cabrera' => [['General Consultation', 'CBC / Lab'], ['Monday', 'Wednesday', 'Friday'], '08:00', '12:00'],
            'Lim' => [['General Consultation', 'ECG', '2D Echo'], ['Tuesday', 'Thursday'], '13:00', '17:00'],
            'Ocampo' => [['General Consultation', 'Pediatric Check-up'], ['Monday', 'Tuesday', 'Thursday'], '09:00', '15:00'],
            'Salazar' => [['Chest X-ray'], ['Monday', 'Wednesday', 'Friday'], '08:00', '16:00'],
            'Uy' => [['Ultrasound', 'Prenatal Check-up'], ['Tuesday', 'Friday', 'Saturday'], '10:00', '14:00'],
            'Paredes' => [['General Consultation'], ['Thursday', 'Saturday'], '08:00', '12:00'],
        ];

        foreach ($schedules as $lastName => [$services, $days, $start, $end]) {
            $doctor = Doctor::where('last_name', $lastName)->firstOrFail();

            foreach ($services as $serviceName) {
                $service = Service::where('service_name', $serviceName)->firstOrFail();

                foreach ($days as $day) {
                    DoctorService::updateOrCreate(
                        [
                            'doctor_id' => $doctor->doctor_id,
                            'service_id' => $service->service_id,
                            'day_of_week' => $day,
                        ],
                        [
                            'avail_start_time' => $start,
                            'avail_end_time' => $end,
                            'slot_interval_time' => 30,
                            'availability_status' => $doctor->doctors_status === 'Active' ? 'Available' : 'Unavailable',
                        ]
                    );
                }
            }
        }
    }
}
