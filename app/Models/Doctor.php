<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Doctor extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'doctors';

    const UPDATED_AT = null;

    protected $fillable = [
        'first_name',
        'last_name',
        'specialization',
        'phone_num',
        'email',
        'doctors_status',
        'doctors_calendar',
        'profile_image',
    ];

    protected function casts(): array
    {
        return [
            'doctors_calendar' => 'array',
        ];
    }

    public function services()
    {
        return $this->hasMany(DoctorService::class, 'doctor_id', '_id');
    }

    public function doctorServices()
    {
        return $this->hasMany(DoctorService::class, 'doctor_id', '_id');
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'doctor_id', '_id');
    }
}
