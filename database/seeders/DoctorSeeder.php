<?php

namespace Database\Seeders;

use App\Models\Doctor;
use Illuminate\Database\Seeder;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        // first, last, specialization, fee, status
        $doctors = [
            ['Elena', 'Cabrera', 'Internal Medicine', 500, 'Active'],
            ['Roberto', 'Lim', 'Cardiology', 800, 'Active'],
            ['Anna Marie', 'Ocampo', 'Pediatrics', 450, 'Active'],
            ['Victor', 'Salazar', 'Radiology', 600, 'Active'],
            ['Carmela', 'Uy', 'OB-Gynecology', 700, 'Active'],
            ['Jose', 'Paredes', 'Family Medicine', 400, 'Inactive'],
            ['Miguel', 'Santiago', 'Dermatology', 650, 'Active'],
            ['Patricia', 'Gomez', 'ENT', 550, 'Active'],
            ['Andres', 'Villar', 'Orthopedics', 750, 'Active'],
            ['Sofia', 'Aquino', 'Ophthalmology', 600, 'Active'],
        ];

        foreach ($doctors as [$first, $last, $specialization, $fee, $status]) {
            Doctor::updateOrCreate(
                ['first_name' => $first, 'last_name' => $last],
                [
                    'specialization' => $specialization,
                    'consultation_fee' => $fee,
                    'doctors_status' => $status,
                ]
            );
        }
    }
}
