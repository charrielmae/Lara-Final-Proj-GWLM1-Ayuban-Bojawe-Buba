<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class AvailedService extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'availed_services';

    public $timestamps = false;

    protected $fillable = [
        'appointment_id',
        'doctor_services_id',
        'quantity',
        'price_at_booking',
        'service_remarks',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'price_at_booking' => 'decimal:2',
        ];
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class, 'appointment_id', '_id');
    }

    public function doctorService()
    {
        return $this->belongsTo(DoctorService::class, 'doctor_services_id', '_id');
    }
}
