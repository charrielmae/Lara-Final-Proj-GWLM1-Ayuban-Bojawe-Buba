<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

// Sample customer accounts for the appointments. All passwords are "password".
class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            ['Paolo', 'Navarro', '09171234501'],
            ['Angela', 'Torres', '09171234502'],
            ['Mark', 'Villanueva', '09171234503'],
            ['Liza', 'Mendoza', '09171234504'],
            ['Ramon', 'Garcia', '09171234505'],
            ['Teresa', 'Aquino', '09171234506'],
            ['Dennis', 'Ramos', '09171234507'],
            ['Grace', 'Bautista', '09171234508'],
            ['Noel', 'Castillo', '09171234509'],
            ['Irene', 'Flores', '09171234510'],
        ];

        foreach ($customers as [$first, $last, $phone]) {
            // firstOrCreate never changes an account that is already there.
            User::firstOrCreate(['email' => strtolower("$first.$last@example.com")], [
                'first_name' => $first,
                'last_name' => $last,
                'phone_number' => $phone,
                'password_hash' => Hash::make('password'),
                'role' => 'customer',
                'account_status' => 'active',
                'failed_login_attempts' => 0,
                'must_change_password' => false,
            ]);
        }
    }
}
