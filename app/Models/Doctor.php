<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use MongoDB\Laravel\Eloquent\Model;

class Doctor extends Model
{
    protected $connection = 'mongodb';

    protected $table = 'doctors';

    protected $fillable = [
        'first_name',
        'last_name',
        'specialization',
        'phone_num',
        'email',
        'consultation_fee',
        'doctors_status',
        'doctors_calendar',
        'profile_image',
    ];

    protected $casts = [
        'consultation_fee' => 'float',
        'doctors_calendar' => 'array',
    ];

    protected function fullName(): Attribute
    {
        return Attribute::get(fn () => "Dr. {$this->first_name} {$this->last_name}");
    }

    public function doctorServices()
    {
        return $this->hasMany(DoctorService::class, 'doctor_id');
    }

    // Ayuban's doctor dashboard reads the schedules by this name.
    public function services()
    {
        return $this->doctorServices();
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'doctor_id');
    }
}