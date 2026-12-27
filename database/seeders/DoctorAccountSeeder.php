<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

// Three test doctor logins for the doctor dashboard. Safe to run more than once.
class DoctorAccountSeeder extends Seeder
{
    public function run(): void
    {
        $doctors = [
            ['Miguel', 'Santos', 'Musculoskeletal Radiology', 'miguel.santos@example.com', 'Miguel#2026'],
            ['Andrea', 'Villanueva', 'Breast Imaging', 'andrea.villanueva@example.com', 'Andrea#2026'],
            ['Carlo', 'Mendoza', 'Interventional Radiology', 'carlo.mendoza@example.com', 'Carlo#2026'],
        ];

        foreach ($doctors as [$first, $last, $specialization, $email, $password]) {
            User::updateOrCreate(
                ['email' => $email],
                [
                    'first_name' => $first,
                    'last_name' => $last,
                    'password_hash' => Hash::make($password),
                    'role' => 'doctor',
                    'account_status' => 'active',
                    'failed_login_attempts' => 0,
                    'must_change_password' => false,
                ]
            );

            Doctor::updateOrCreate(
                ['email' => $email],
                [
                    'first_name' => $first,
                    'last_name' => $last,
                    'specialization' => $specialization,
                    'consultation_fee' => 500,
                    'doctors_status' => 'active',
                ]
            );
        }
    }
}
