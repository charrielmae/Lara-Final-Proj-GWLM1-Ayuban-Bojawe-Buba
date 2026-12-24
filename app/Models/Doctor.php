<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $primaryKey = 'doctor_id';

    protected $fillable = [
        'first_name', 'last_name', 'specialization', 'phone_num', 'email',
        'consultation_fee', 'doctors_status', 'doctors_calendar',
    ];

    protected $casts = [
        'consultation_fee' => 'decimal:2',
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

    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'doctor_id');
    }
}
