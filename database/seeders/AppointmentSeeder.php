<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\DoctorService;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

// Run after the Doctor, Service and DoctorService seeders.
// It adds its own sample customers, because every appointment belongs to one.
class AppointmentSeeder extends Seeder
{
    public function run(): void
    {
        // days from today => status of each appointment on that day
        // Dates follow today() so the demo always has a queue and reminders.
        $plan = [
            -7 => ['completed', 'no_show'],
            -3 => ['completed', 'cancelled'],
            -1 => ['completed', 'completed'],
            0 => ['checked_in', 'checked_in', 'scheduled', 'scheduled'],
            1 => ['scheduled', 'rescheduled', 'scheduled', 'pending'],
            3 => ['scheduled', 'cancelled', 'pending'],
            6 => ['scheduled', 'pending'],
        ];
        $reasons = ['Follow-up check-up', 'Fever and cough', 'Annual physical exam', 'Chest pain', 'Laboratory request', 'Pre-employment requirement'];

        $this->call(CustomerSeeder::class);

        $customers = User::where('role', 'customer')->orderBy('last_name')->get();
        $staff = User::whereIn('role', ['staff', 'admin'])->orderBy('role', 'desc')->first();
        $admin = User::where('role', 'admin')->first(); // only an admin can approve
        $count = 0;

        foreach ($plan as $offset => $statuses) {
            $date = today()->addDays($offset);
            $schedules = self::schedulesFor($date);
            $nextStart = []; // next free start time of each doctor on this day
            $queue = 0;

            foreach ($statuses as $i => $status) {
                $schedule = $schedules[$i % $schedules->count()];
                $doctorId = $schedule->doctor_id;

                $start = $nextStart[$doctorId] ?? Carbon::parse($date->toDateString().' '.$schedule->avail_start_time);
                $end = $start->copy()->addMinutes($schedule->service->duration_minutes);
                $nextStart[$doctorId] = $end->copy();

                $approved = ! in_array($status, Appointment::NOT_APPROVED);

                // These patients came to the clinic, so they had a queue number.
                $arrived = in_array($status, ['checked_in', 'completed']);

                Appointment::firstOrCreate(
                    ['appointment_code' => sprintf('A-%s-%03d', $date->format('ymd'), $i + 1)],
                    [
                        'user_id' => (string) $customers[$count % $customers->count()]->id,
                        'doctor_id' => $doctorId,
                        'created_by' => $staff ? (string) $staff->id : null,
                        'appointment_date' => $date->toDateString(),
                        'start_time' => $start->format('H:i'),
                        'end_time' => $end->format('H:i'),
                        'appointment_status' => $status,
                        'reason_for_visit' => $reasons[$count % count($reasons)],
                        'consultation_fee_at_booking' => (float) (Doctor::find($doctorId)->consultation_fee ?? 0),
                        'approved_by' => $approved && $admin ? (string) $admin->id : null,
                        'approved_at' => $approved ? $date->copy()->subDays(8)->setTime(9, 0) : null,
                        'queue_number' => $arrived ? ++$queue : null,
                        'checked_in_at' => $arrived ? $start->copy()->subMinutes(15) : null,
                        'checked_in_by' => $arrived && $staff ? (string) $staff->id : null,
                        'reminder_status' => $offset < 1 ? 'sent' : 'pending',
                        'reminder_at' => $date->copy()->subDay()->setTime(8, 0),
                        'reminder_sent_at' => $offset < 1 ? $date->copy()->subDay()->setTime(8, 0) : null,
                    ]
                );
                $count++;
            }
        }
    }

    // One schedule per doctor working on that day. If nobody works that day
    // (for example Sunday), any schedule is used so the demo still has data.
    public static function schedulesFor(Carbon $date)
    {
        $all = DoctorService::with('service')->where('availability_status', '!=', 'inactive')->get();
        $onDay = $all->where('day_of_week', $date->format('l'));

        return ($onDay->isEmpty() ? $all : $onDay)->unique('doctor_id')->values();
    }
}
