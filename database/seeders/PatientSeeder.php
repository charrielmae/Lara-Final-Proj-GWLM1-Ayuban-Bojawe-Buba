<?php

namespace Database\Seeders;

use App\Models\Patient;
use Illuminate\Database\Seeder;

class PatientSeeder extends Seeder
{
    public function run(): void
    {
        // first, last, birth date, sex, contact, barangay
        $patients = [
            ['Kristine Joy', 'Torres', '2001-02-11', 'Female', '0927 640 1159', 'Imadejas'],
            ['Paolo', 'Navarro', '1990-06-03', 'Male', '0915 903 2284', 'Golden Ribbon'],
            ['Teresita', 'Ramos', '1979-09-21', 'Female', '0947 218 6630', 'Baan'],
            ['Jerome', 'Castillo', '2007-01-30', 'Male', '0936 520 4417', 'Obrero'],
            ['Liza', 'Mendoza', '1964-05-17', 'Female', '0918 774 2051', 'Bancasi'],
            ['Mark Anthony', 'Gonzales', '1993-08-08', 'Male', '0999 301 8862', 'Doongan'],
            ['Grace', 'Villanueva', '1985-04-25', 'Female', '0905 662 3018', 'Ampayon'],
            ['Ramon', 'Bautista', '1972-10-12', 'Male', '0928 115 7740', 'J.C. Aquino Ave'],
            ['Angelica', 'Reyes', '1997-03-14', 'Female', '0917 482 1193', 'Libertad'],
            ['Daniel', 'Flores', '1988-12-01', 'Male', '0919 555 0142', 'Ambago'],
        ];

        // Codes are set here because DatabaseSeeder turns model events off.
        foreach ($patients as $i => [$first, $last, $birth, $sex, $contact, $place]) {
            Patient::updateOrCreate(
                ['patient_code' => sprintf('P-%d-%04d', now()->year, $i + 1)],
                [
                    'first_name' => $first,
                    'last_name' => $last,
                    'birth_date' => $birth,
                    'sex' => $sex,
                    'contact_number' => $contact,
                    'address' => "$place, Butuan City",
                ]
            );
        }
    }
}
