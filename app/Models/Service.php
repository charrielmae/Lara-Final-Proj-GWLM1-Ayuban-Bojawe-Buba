<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $primaryKey = 'service_id';

    protected $fillable = [
        'service_name', 'description', 'duration_minutes', 'price', 'service_status',
    ];

    protected $casts = ['price' => 'decimal:2'];

    public function doctorServices()
    {
        return $this->hasMany(DoctorService::class, 'service_id');
    }
}
