<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorService extends Model
{
    protected $table = 'doctors_services';

    protected $primaryKey = 'doctor_services_id';

    protected $fillable = [
        'doctor_id', 'service_id', 'scope', 'day_of_week', 'avail_start_time',
        'avail_end_time', 'slot_interval_time', 'availability_status',
    ];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }
}
