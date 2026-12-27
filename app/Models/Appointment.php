<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Carbon;
use MongoDB\Laravel\Eloquent\Model;

class Appointment extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'appointments';

    const STATUSES = ['scheduled', 'rescheduled', 'checked_in', 'completed', 'cancelled', 'no_show'];

    // Not yet arrived: can still be edited, reminded and checked in.
    // "pending" is the status used by bookings made before this module.
    const OPEN = ['scheduled', 'rescheduled', 'pending'];

    // Arrived and not finished. "waiting", "priority_waiting" and
    // "in_consultation" are set from the doctor dashboard.
    const ARRIVED = ['checked_in', 'waiting', 'priority_waiting', 'in_consultation'];

    protected $fillable = [
        'appointment_code',
        'patient_id',
        'user_id',
        'doctor_id',
        'created_by',
        'appointment_date',
        'start_time',
        'end_time',
        'queue_number',
        'priority_number',
        'appointment_status',
        'reason_for_visit',
        'remarks',
        'consultation_fee_at_booking',
        'checked_in_at',
        'checked_in_by',
        'reminder_status',
        'reminder_at',
        'reminder_sent_at',
    ];

    protected function casts(): array
    {
        return [
            'queue_number' => 'integer',
            'priority_number' => 'integer',
            'consultation_fee_at_booking' => 'float',
            'checked_in_at' => 'datetime',
            'reminder_at' => 'datetime',
            'reminder_sent_at' => 'datetime',
        ];
    }

    // Deleting an appointment also deletes its availed services.
    protected static function booted(): void
    {
        static::deleting(fn (Appointment $appointment) => $appointment->availedServices()->delete());
    }

    // Staff bookings point to a patient record. Online bookings have no patient
    // record yet, so the customer's account name is used instead.
    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id', '_id')
            ->withDefault(function (Patient $patient, Appointment $appointment) {
                if (! $appointment->patient_id) {
                    $patient->first_name = $appointment->user?->first_name;
                    $patient->last_name = $appointment->user?->last_name;
                }
            });
    }

    // The customer account that booked online (empty for staff bookings).
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', '_id');
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'doctor_id', '_id');
    }

    public function checkedInBy()
    {
        return $this->belongsTo(User::class, 'checked_in_by', '_id');
    }

    public function availedServices()
    {
        return $this->hasMany(AvailedService::class, 'appointment_id', '_id');
    }

    public function isOpen(): bool
    {
        return in_array($this->appointment_status, self::OPEN);
    }

    public function hasArrived(): bool
    {
        return in_array($this->appointment_status, self::ARRIVED);
    }

    public function canCheckIn(): bool
    {
        return $this->isOpen() && $this->appointment_date === today()->toDateString();
    }

    protected function patientName(): Attribute
    {
        return Attribute::get(fn () => trim("{$this->patient->first_name} {$this->patient->last_name}") ?: 'Unknown patient');
    }

    protected function doctorName(): Attribute
    {
        return Attribute::get(fn () => $this->doctor
            ? "Dr. {$this->doctor->first_name} {$this->doctor->last_name}"
            : 'Doctor removed');
    }

    protected function statusLabel(): Attribute
    {
        return Attribute::get(fn () => ucfirst(str_replace('_', ' ', $this->appointment_status)));
    }

    // Example: Mon, Dec 28, 2026
    protected function dateLabel(): Attribute
    {
        return Attribute::get(fn () => Carbon::parse($this->appointment_date)->format('D, M j, Y'));
    }

    // Example: 8:00 AM - 8:30 AM
    protected function timeLabel(): Attribute
    {
        return Attribute::get(fn () => Carbon::parse($this->start_time)->format('g:i A')
            .' - '.Carbon::parse($this->end_time)->format('g:i A'));
    }

    // Consultation fee + (price x quantity) of every availed service.
    protected function totalFee(): Attribute
    {
        return Attribute::get(fn () => (float) $this->consultation_fee_at_booking
            + $this->availedServices->sum(fn (AvailedService $availed) => $availed->subtotal));
    }
}
