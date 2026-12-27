<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Service extends Model
{
    protected $connection = 'mongodb';

    protected $table = 'services';

    protected $fillable = [
        'service_name', 'description', 'duration_minutes', 'default_price', 'service_status',
    ];

    protected $casts = ['default_price' => 'float', 'duration_minutes' => 'integer'];

    public function doctorServices()
    {
        return $this->hasMany(DoctorService::class, 'service_id');
    }
}
