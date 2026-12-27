<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use MongoDB\Laravel\Eloquent\Model;

class Patient extends Model
{
    protected $connection = 'mongodb';

    protected $table = 'patients';

    protected $fillable = [
        'patient_code', 'first_name', 'last_name', 'birth_date', 'sex',
        'contact_number', 'email', 'address', 'emergency_contact_name',
        'emergency_contact_number', 'medical_notes',
    ];

    protected $casts = ['birth_date' => 'date'];

    // Gives a new patient the next code: P-2026-0001, P-2026-0002, ...
    protected static function booted(): void
    {
        static::creating(function (Patient $patient) {
            if ($patient->patient_code) {
                return;
            }

            $year = now()->year;
            $last = static::where('patient_code', 'like', "P-$year-%")->max('patient_code');
            $next = $last ? (int) substr($last, -4) + 1 : 1;
            $patient->patient_code = sprintf('P-%d-%04d', $year, $next);
        });
    }

    protected function fullName(): Attribute
    {
        return Attribute::get(fn () => "{$this->last_name}, {$this->first_name}");
    }

    protected function age(): Attribute
    {
        return Attribute::get(fn () => $this->birth_date?->age);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'patient_id');
    }
}
