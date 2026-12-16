<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Doctor extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'doctors';

    protected $fillable = [
        'name',
        'specialty',
        'email',
        'phone',
        'schedule',
    ];
}
