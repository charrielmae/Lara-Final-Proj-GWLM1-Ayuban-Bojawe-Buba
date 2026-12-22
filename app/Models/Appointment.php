<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Appointment extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'appointments';

    protected $fillable = [
        'user_id',
        'doctor_id',
        'appointment_date',
        'start_time',
        'end_time',
        'queue_number',
        'priority_number',
        'appointment_status',
        'remarks',
        'reminder_status',
        'reminder_at',
        'reminder_sent_at',
    ];

    protected function casts(): array
    {
        return [
            'queue_number' => 'integer',
            'priority_number' => 'integer',
            'reminder_at' => 'datetime',
            'reminder_sent_at' => 'datetime',
        ];
    }

    public function patient()
    {
        return $this->belongsTo(User::class, 'user_id', '_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', '_id');
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'doctor_id', '_id');
    }

    public function availedServices()
    {
        return $this->hasMany(AvailedService::class, 'appointment_id', '_id');
    }
}
