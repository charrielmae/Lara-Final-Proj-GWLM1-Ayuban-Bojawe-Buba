<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class DoctorLeave extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'doctor_leaves';

    protected $fillable = [
        'doctor_id',
        'leave_date',
        'status',
        'reliever_name',
        'remarks',
    ];

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id', '_id');
    }
}
