<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Carbon;
use MongoDB\Laravel\Eloquent\Model;

class Appointment extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'appointments';

    // At most this many approved appointments per day, for the whole clinic.
    const DAILY_LIMIT = 200;

    // At most this many of them for the same doctor.
    const DOCTOR_DAILY_LIMIT = 40;

    // Approved walk-ins per day. They also count toward DAILY_LIMIT.
    const WALK_IN_DAILY_LIMIT = 200;

    // A customer can cancel only this soon after booking. Staff have no limit.
    const CANCEL_MINUTES = 30;

    const STATUSES = ['pending', 'declined', 'scheduled', 'rescheduled', 'checked_in', 'completed', 'cancelled', 'no_show'];

    // Waiting for the admin ("pending"), refused, or called off.
    // Every other status means that the admin approved the booking.
    const NOT_APPROVED = ['pending', 'declined', 'cancelled'];

    // Approved and not yet arrived: can be reminded and checked in.
    const OPEN = ['scheduled', 'rescheduled'];

    // Arrived and not finished. "waiting", "priority_waiting" and
    // "in_consultation" are set from the doctor dashboard.
    const ARRIVED = ['checked_in', 'waiting', 'priority_waiting', 'in_consultation'];

    protected $fillable = [
        'appointment_code',
        'user_id',
        'patient_type',
        'walk_in_name',
        'walk_in_contact',
        'doctor_id',
        'created_by',
        'approved_by',
        'approved_at',
        'appointment_date',
        'start_time',
        'end_time',
        'queue_number',
        'priority_number',
        'priority_type',
        'is_walk_in',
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
            'approved_at' => 'datetime',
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

    // The patient is a customer account (users collection, role "customer").
    // withDefault() gives an empty account when it was deleted, so pages still open.
    public function patient()
    {
        return $this->belongsTo(User::class, 'user_id', '_id')->withDefault($this->walkInDetails());
    }

    // The same account. The staff desk page reads it by this name.
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', '_id')->withDefault($this->walkInDetails());
    }

    // A walk-in has no account, so pages that read the account get the typed name and number.
    private function walkInDetails(): \Closure
    {
        return function (User $account, Appointment $appointment) {
            $account->first_name = $appointment->walk_in_name;
            $account->phone_number = $appointment->walk_in_contact;
        };
    }

    public function isWalkIn(): bool
    {
        return $this->patient_type === 'walk_in';
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'doctor_id', '_id');
    }

    public function checkedInBy()
    {
        return $this->belongsTo(User::class, 'checked_in_by', '_id');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by', '_id');
    }

    public function availedServices()
    {
        return $this->hasMany(AvailedService::class, 'appointment_id', '_id');
    }

    // How many approved appointments a date already has, for the clinic or for one doctor.
    public static function approvedOn(string $date, ?string $ignoreId = null, ?string $doctorId = null, ?bool $walkIn = null): int
    {
        return self::where('appointment_date', $date)
            ->whereNotIn('appointment_status', self::NOT_APPROVED)
            ->when($ignoreId, fn ($query) => $query->where('_id', '!=', $ignoreId))
            ->when($doctorId, fn ($query) => $query->where('doctor_id', $doctorId))
            ->when($walkIn !== null, fn ($query) => $query->where('patient_type', $walkIn ? '=' : '!=', 'walk_in'))
            ->count();
    }

    // Booked by the customer, not by staff for them.
    public function isOnlineBooking(): bool
    {
        return $this->user_id && $this->created_by === $this->user_id;
    }

    public function isPending(): bool
    {
        return $this->appointment_status === 'pending';
    }

    // Can still be edited or cancelled.
    public function isEditable(): bool
    {
        return $this->isPending() || $this->isOpen();
    }

    public function canBeCancelledBy(User $user): bool
    {
        if (! $this->isEditable()) {
            return false;
        }

        return in_array($user->role, ['admin', 'staff'])
            || ($this->created_at && $this->created_at->gte(now()->subMinutes(self::CANCEL_MINUTES)));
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
