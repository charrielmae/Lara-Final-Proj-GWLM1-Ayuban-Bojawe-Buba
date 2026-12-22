<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class DoctorService extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'doctors_services';

    public $timestamps = false;

    protected $fillable = [
        'doctor_id',
        'service_id',
        'scope',
        'day_of_week',
        'avail_start_time',
        'avail_end_time',
        'slot_interval_time',
        'availability_status',
    ];

    protected function casts(): array
    {
        return [
            'slot_interval_time' => 'integer',
        ];
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'doctor_id', '_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id', '_id');
    }

    public function availedServices()
    {
        return $this->hasMany(AvailedService::class, 'doctor_services_id', '_id');
    }
}
