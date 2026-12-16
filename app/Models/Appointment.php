<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Appointment extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'appointments';

    protected $fillable = [
        'user_id',
        'patient_name',
        'doctor_id',
        'doctor_name',
        'service_id',
        'service_name',
        'appointment_date',
        'status',
        'notes',
    ];
}
