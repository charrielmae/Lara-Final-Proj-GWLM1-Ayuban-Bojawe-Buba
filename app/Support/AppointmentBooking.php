<?php

namespace App\Support;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\DoctorLeave;
use App\Models\DoctorService;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\ValidationException;

// The booking rules: daily limit, duty hours, doctor's days and leave, lunch break, double booking, end time,
// saved prices and admin approval.
// Used by the form (live check) and again by the server when saving.
class AppointmentBooking
{
    // Regular duty hours of every doctor, as on the doctor's calendar page.
    // Change the times here. A day that is not in the list is closed.
    const DUTY_HOURS = [
        'Monday' => ['08:00', '17:00'],
        'Tuesday' => ['08:00', '17:00'],
        'Wednesday' => ['08:00', '17:00'],
        'Thursday' => ['08:00', '17:00'],
        'Friday' => ['08:00', '17:00'],
        'Saturday' => ['08:00', '12:00'],
    ];

    // Nobody is seen during lunch. A visit may end at 12:00 or start at 13:00.
    const LUNCH_START = '12:00';
    const LUNCH_END = '13:00';

    // Doctors shown on the form. A doctor who is on leave is listed but cannot be chosen.
    public static function bookableDoctors()
    {
        return Doctor::where('doctors_status', '!=', 'inactive')
            ->orderBy('last_name')
            ->get();
    }

    // Schedules that are switched on and still have their service.
    public static function schedulesOf(string $doctorId)
    {
        return DoctorService::with('service')
            ->where('doctor_id', $doctorId)
            ->get()
            ->filter(fn ($schedule) => $schedule->service
                && strtolower($schedule->service->service_status ?? 'active') !== 'inactive'
                && ! in_array(strtolower($schedule->availability_status ?? 'available'), ['inactive', 'unavailable']))
            ->values();
    }

    /**
     * Checks one slot.
     *
     * @return array{problem: ?string, end_time: ?string, schedules: \Illuminate\Support\Collection}
     */
    public function check(Doctor $doctor, string $date, string $start, array $serviceIds, ?string $ignoreId = null, bool $walkIn = false): array
    {
        $name = "Dr. {$doctor->last_name}";
        $day = Carbon::parse($date)->format('l');

        if ($full = self::fullMessage($date, (string) $doctor->id, $ignoreId, $walkIn)) {
            return $this->result($full);
        }

        if (in_array(strtolower($doctor->doctors_status ?? 'active'), ['inactive', 'on_leave'])) {
            return $this->result("$name is not available for booking right now.");
        }

        if ($problem = self::leaveProblem($doctor, $date)) {
            return $this->result($problem);
        }

        if (! isset(self::DUTY_HOURS[$day])) {
            return $this->result("The clinic is closed on $day.");
        }

        [$opens, $closes] = self::DUTY_HOURS[$day];

        // The Doctors page says which days the doctor works and with which services
        // (no weekday means every day). The times come from DUTY_HOURS.
        $schedules = self::schedulesOf((string) $doctor->id)
            ->filter(fn ($schedule) => ! $schedule->day_of_week || strcasecmp($schedule->day_of_week, $day) === 0);

        if ($schedules->isEmpty()) {
            return $this->result("$name has no duty on $day.");
        }

        $chosen = $schedules->whereIn('service_id', $serviceIds)->keyBy('service_id');

        if ($chosen->count() !== count(array_unique($serviceIds))) {
            return $this->result("$name does not offer every chosen service on $day.");
        }

        // End time = start time + duration of the chosen services.
        $startsAt = Carbon::parse("$date $start");
        $endsAt = $startsAt->copy()->addMinutes($chosen->sum(fn ($schedule) => $schedule->service->duration_minutes ?: 30));
        $end = $endsAt->format('H:i');

        // Times are 24-hour "08:00" text, so they compare in the right order.
        if ($problem = self::leaveProblem($doctor, $date, $end)) {
            return $this->result($problem, $end);
        }

        if ($start < self::LUNCH_END && $end > self::LUNCH_START) {
            return $this->result('The clinic is on lunch break from '.self::lunchLabel()
                .'. This visit would be from '.$startsAt->format('g:i A').' to '.$endsAt->format('g:i A').'.', $end);
        }

        if ($start < $opens || $end > $closes || ! $endsAt->isSameDay($startsAt)) {
            return $this->result("Outside duty hours. Duty hours on $day are ".self::timeRange($opens, $closes)
                .', and this visit would be from '.$startsAt->format('g:i A').' to '.$endsAt->format('g:i A').'.', $end);
        }

        // Two visits overlap when each one starts before the other ends.
        $taken = Appointment::where('doctor_id', (string) $doctor->id)
            ->where('appointment_date', $date)
            ->whereNotIn('appointment_status', ['cancelled', 'declined'])
            ->where('start_time', '<', $end)
            ->where('end_time', '>', $start)
            ->when($ignoreId, fn ($query) => $query->where('_id', '!=', $ignoreId))
            ->first();

        if ($taken) {
            return $this->result("$name is already booked from {$taken->time_label}.", $end);
        }

        return $this->result(null, $end, $chosen);
    }

    // Leave and half days the doctor marked on their calendar, from the given date on:
    // ['2026-12-31' => 'leave', '2027-01-04' => 'half']. The doctor's private remarks are left out.
    public static function leavesOf(Doctor $doctor, string $from): array
    {
        // DoctorLeave comes from Member 1's branch. Before it, leave days were saved on the doctor.
        if (! class_exists(DoctorLeave::class)) {
            return collect($doctor->doctors_calendar['leave_dates'] ?? [])
                ->filter(fn ($date) => $date >= $from)->sort()
                ->mapWithKeys(fn ($date) => [$date => 'leave'])->all();
        }

        // Leave days are saved under the doctor's user account, which has the same email.
        $account = $doctor->email
            ? User::where('email', $doctor->email)->where('role', 'doctor')->first()
            : null;

        return $account
            ? DoctorLeave::where('doctor_id', (string) $account->id)
                ->where('leave_date', '>=', $from)
                ->orderBy('leave_date')
                ->get()
                ->mapWithKeys(fn ($leave) => [$leave->leave_date => $leave->status])->all()
            : [];
    }

    // Why the doctor's leave stops a visit, or null. $end is the time the visit ends, when known.
    private static function leaveProblem(Doctor $doctor, string $date, ?string $end = null): ?string
    {
        $leave = self::leavesOf($doctor, $date)[$date] ?? null;
        $name = "Dr. {$doctor->last_name}";

        if ($leave === 'leave') {
            return "$name is on leave on ".Carbon::parse($date)->format('F j, Y').'. Please choose another date.';
        }

        if ($leave === 'half' && $end > self::LUNCH_START) {
            return "$name is on half-day duty on this date, mornings only. The visit must end by "
                .Carbon::parse(self::LUNCH_START)->format('g:i A').'.';
        }

        return null;
    }

    // Duty hours by weekday: ['Monday' => '8:00 AM to 5:00 PM (lunch 12:00 PM to 1:00 PM)', ...]
    // With a doctor's schedules, only the days that doctor works.
    public static function dutyHours($schedules = null): array
    {
        $days = $schedules?->pluck('day_of_week');

        return collect(self::DUTY_HOURS)
            // A schedule without a weekday means every day.
            ->filter(fn ($hours, $day) => ! $days || $days->contains(fn ($worksOn) => ! $worksOn || strcasecmp($worksOn, $day) === 0))
            ->map(fn ($hours) => self::timeRange(...$hours)
                .($hours[1] > self::LUNCH_START ? ' (lunch '.self::lunchLabel().')' : ''))
            ->all();
    }

    // 12:00 PM to 1:00 PM
    public static function lunchLabel(): string
    {
        return self::timeRange(self::LUNCH_START, self::LUNCH_END);
    }

    // '08:00', '17:00' => 8:00 AM to 5:00 PM
    private static function timeRange(string $from, string $to): string
    {
        return Carbon::parse($from)->format('g:i A').' to '.Carbon::parse($to)->format('g:i A');
    }

    // Creates an appointment, or updates the one given.
    public function save(array $data, User $user, ?Appointment $appointment = null): Appointment
    {
        // Only one booking per date is saved at a time, so two people
        // cannot take the same slot or the same code at the same moment.
        return Cache::store('file')->lock('booking-'.$data['appointment_date'], 10)->block(5, function () use ($data, $user, $appointment) {
            $doctor = Doctor::findOrFail($data['doctor_id']);
            $quantities = $data['services']; // service id => quantity

            $slot = $this->check(
                $doctor,
                $data['appointment_date'],
                $data['start_time'],
                array_map('strval', array_keys($quantities)),
                $appointment ? (string) $appointment->id : null,
                ($data['patient_type'] ?? null) === 'walk_in',
            );

            if ($slot['problem']) {
                throw ValidationException::withMessages(['start_time' => $slot['problem']]);
            }

            $isNew = ! $appointment;
            $appointment ??= new Appointment([
                'appointment_code' => $this->nextCode($data['appointment_date']),
                'created_by' => (string) $user->id,
            ]);

            $moved = $isNew
                || $appointment->appointment_date !== $data['appointment_date']
                || $appointment->start_time !== $data['start_time']
                || $appointment->doctor_id !== (string) $doctor->id;

            // A new booking, or a new date, time or doctor, needs the admin's approval.
            if ($moved) {
                $appointment->fill([
                    'appointment_status' => 'pending',
                    'reminder_status' => 'pending',
                    'reminder_at' => Carbon::parse($data['appointment_date'])->subDay()->setTime(8, 0),
                    'reminder_sent_at' => null,
                ]);
            }

            // The fee is copied once, so later fee changes do not alter this record.
            if ($isNew || $appointment->doctor_id !== (string) $doctor->id) {
                $appointment->consultation_fee_at_booking = (float) ($doctor->consultation_fee ?? 0);
            }

            $appointment->fill([
                'user_id' => $data['user_id'] ?? null, // the patient's customer account
                'patient_type' => $data['patient_type'] ?? 'registered',
                'walk_in_name' => $data['walk_in_name'] ?? null,
                'walk_in_contact' => $data['walk_in_contact'] ?? null,
                'doctor_id' => (string) $doctor->id,
                'appointment_date' => $data['appointment_date'],
                'start_time' => $data['start_time'],
                'end_time' => $slot['end_time'],
                'reason_for_visit' => $data['reason_for_visit'],
                'remarks' => $data['remarks'] ?? null,
            ])->save();

            $this->saveServices($appointment, $slot['schedules'], $quantities);

            return $appointment;
        });
    }

    // Approves a pending booking. Returns the problem, or null when approved.
    public function approve(Appointment $appointment, User $admin): ?string
    {
        $date = $appointment->appointment_date;

        // The same lock as save(), so two approvals cannot both take the last slot.
        return Cache::store('file')->lock('booking-'.$date, 10)->block(5, function () use ($appointment, $admin, $date) {
            $appointment->refresh();

            if (! $appointment->isPending() || $appointment->appointment_date !== $date) {
                return 'This booking was changed by someone else. Please check it again.';
            }

            // The doctor may have marked a leave after this was booked.
            if ($appointment->doctor && $problem = self::leaveProblem($appointment->doctor, $date, $appointment->end_time)) {
                return $problem;
            }

            if ($date < today()->toDateString()) {
                return 'The date of this booking has passed. Decline it instead.';
            }

            if ($full = self::fullMessage($date, $appointment->doctor_id, null, $appointment->isWalkIn())) {
                return $full;
            }

            $appointment->update([
                // It was approved before, so this approval is for a new schedule.
                'appointment_status' => $appointment->approved_at ? 'rescheduled' : 'scheduled',
                'approved_by' => (string) $admin->id,
                'approved_at' => now(),
            ]);

            return null;
        });
    }

    // How many more bookings can be approved for this doctor on this date.
    public static function slotsLeft(string $date, string $doctorId, bool $walkIn = false): int
    {
        return max(0, min(
            Appointment::DAILY_LIMIT - Appointment::approvedOn($date),
            $walkIn ? Appointment::WALK_IN_DAILY_LIMIT - Appointment::approvedOn($date, null, null, true) : Appointment::DAILY_LIMIT,
            Appointment::DOCTOR_DAILY_LIMIT - Appointment::approvedOn($date, null, $doctorId),
        ));
    }

    // Says which limit is reached, or null when there is still room.
    private static function fullMessage(string $date, string $doctorId, ?string $ignoreId = null, bool $walkIn = false): ?string
    {
        $day = Carbon::parse($date)->format('F j, Y');

        if ($walkIn) {
            if (Appointment::approvedOn($date, $ignoreId, null, true) >= Appointment::WALK_IN_DAILY_LIMIT) {
                return "$day is full for walk-ins. The limit is ".Appointment::WALK_IN_DAILY_LIMIT.' per day.';
            }
        }

        // The clinic's total for the day, walk-ins and online bookings together.
        if (Appointment::approvedOn($date, $ignoreId) >= Appointment::DAILY_LIMIT) {
            return "$day is full. The limit is ".Appointment::DAILY_LIMIT.' approved appointments per day.';
        }

        if (Appointment::approvedOn($date, $ignoreId, $doctorId) >= Appointment::DOCTOR_DAILY_LIMIT) {
            return "This doctor is full on $day. The limit is ".Appointment::DOCTOR_DAILY_LIMIT.' approved appointments per doctor per day.';
        }

        return null;
    }

    // Makes the availed services match the form. Services that were
    // already booked keep the price they were booked at.
    private function saveServices(Appointment $appointment, $schedules, array $quantities): void
    {
        $booked = $appointment->availedServices()->with('doctorService')->get()
            ->keyBy(fn ($availed) => $availed->doctorService?->service_id ?? 'removed-'.$availed->id);

        foreach ($schedules as $serviceId => $schedule) {
            $availed = $booked->pull($serviceId)
                ?? $appointment->availedServices()->make(['price_at_booking' => (float) ($schedule->service->default_price ?? 0)]);

            $availed->fill([
                'appointment_id' => (string) $appointment->id,
                'doctor_services_id' => (string) $schedule->id,
                'quantity' => (int) $quantities[$serviceId],
            ])->save();
        }

        $booked->each->delete(); // what is left was unticked
        $appointment->unsetRelation('availedServices');
    }

    // A-261206-001, A-261206-002, ... counted per appointment date.
    private function nextCode(string $date): string
    {
        $prefix = 'A-'.Carbon::parse($date)->format('ymd').'-';
        $last = Appointment::where('appointment_code', 'like', $prefix.'%')->orderBy('appointment_code', 'desc')->first();

        return $prefix.sprintf('%03d', $last ? (int) substr($last->appointment_code, -3) + 1 : 1);
    }

    private function result(?string $problem, ?string $end = null, $schedules = null): array
    {
        return ['problem' => $problem, 'end_time' => $end, 'schedules' => $schedules ?? collect()];
    }
}
