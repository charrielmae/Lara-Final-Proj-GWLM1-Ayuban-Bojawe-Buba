<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Service extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'services';

    const UPDATED_AT = null;

    protected $fillable = [
        'service_name',
        'description',
        'duration_minutes',
        'service_status',
    ];

    protected function casts(): array
    {
        return [
            'duration_minutes' => 'integer',
        ];
    }

    public function doctorServices()
    {
        return $this->hasMany(DoctorService::class, 'service_id', '_id');
    }
}
