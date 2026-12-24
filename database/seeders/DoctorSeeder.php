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
            ['Elena', 'Cabrera', 'Internal Medicine', 500, 'active'],
            ['Roberto', 'Lim', 'Cardiology', 800, 'active'],
            ['Anna Marie', 'Ocampo', 'Pediatrics', 450, 'active'],
            ['Victor', 'Salazar', 'Radiology', 600, 'active'],
            ['Carmela', 'Uy', 'OB-Gynecology', 700, 'active'],
            ['Jose', 'Paredes', 'Family Medicine', 400, 'inactive'],
            ['Miguel', 'Santiago', 'Dermatology', 650, 'active'],
            ['Patricia', 'Gomez', 'ENT', 550, 'active'],
            ['Andres', 'Villar', 'Orthopedics', 750, 'active'],
            ['Sofia', 'Aquino', 'Ophthalmology', 600, 'active'],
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
