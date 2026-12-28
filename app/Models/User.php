<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use MongoDB\Laravel\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use Notifiable;

    protected $connection = 'mongodb';
    protected $collection = 'users';

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone_number',
        'password_hash',
        'role',
        'account_status',
        'failed_login_attempts',
        'locked_until',
        'must_change_password',
        'password_change_at',
        'avatar',
        'emergency_contact_name',
        'emergency_contact_phone',
        'bio',
        'sub_specialties',
        'two_factor_enabled',
    ];

    protected $hidden = [
        'password',
        'password_hash',
        'remember_token',
    ];

    public function getAuthPassword(): string
    {
        return (string) ($this->password_hash ?: $this->password);
    }

    protected function casts(): array
    {
        return [
            'failed_login_attempts' => 'integer',
            'locked_until' => 'datetime',
            'must_change_password' => 'boolean',
            'password_change_at' => 'datetime',
        ];
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'user_id', '_id');
    }
}
