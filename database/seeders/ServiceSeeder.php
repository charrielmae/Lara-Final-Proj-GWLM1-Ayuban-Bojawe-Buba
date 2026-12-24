<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        // name, minutes, price (sample prices)
        $services = [
            ['General Consultation', 30, 0],
            ['ECG', 15, 350],
            ['Chest X-ray', 15, 400],
            ['CBC / Lab', 15, 250],
            ['Ultrasound', 30, 900],
            ['2D Echo', 45, 2500],
            ['Urinalysis', 10, 100],
            ['Pediatric Check-up', 30, 0],
            ['Prenatal Check-up', 30, 0],
            ['Medical Certificate', 10, 150],
        ];

        foreach ($services as [$name, $minutes, $price]) {
            Service::updateOrCreate(
                ['service_name' => $name],
                ['duration_minutes' => $minutes, 'default_price' => $price, 'service_status' => 'Active']
            );
        }
    }
}
