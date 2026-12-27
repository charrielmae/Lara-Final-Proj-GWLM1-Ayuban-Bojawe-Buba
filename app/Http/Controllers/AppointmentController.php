<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\User;
use App\Support\AppointmentBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

// Who may open each page is set in routes/member3.php.
class AppointmentController extends Controller
{
    // Admin and staff see every appointment. A customer sees only their own.
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'string', 'in:'.implode(',', Appointment::STATUSES)],
            'doctor_id' => ['nullable', 'string'],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $query = Appointment::with(['patient', 'doctor', 'availedServices']);

        if (! $this->isStaff()) {
            $query->where('user_id', (string) Auth::id());
        }

        if ($search = trim($filters['search'] ?? '')) {
            $query->where(function ($query) use ($search) {
                $query->where('appointment_code', 'like', "%$search%");

                if ($this->isStaff()) {
                    $query->orWhereIn('user_id', $this->customerIdsMatching($search))
                        ->orWhere('walk_in_name', 'like', "%$search%");
                }
            });
        }

        $appointments = $query
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('appointment_status', $status))
            ->when($filters['doctor_id'] ?? null, fn ($query, $id) => $query->where('doctor_id', $id))
            ->when($filters['date_from'] ?? null, fn ($query, $date) => $query->where('appointment_date', '>=', $date))
            ->when($filters['date_to'] ?? null, fn ($query, $date) => $query->where('appointment_date', '<=', $date))
            ->orderBy('appointment_date', 'desc')
            ->orderBy('start_time')
            ->paginate(10)
            ->withQueryString();

        return view('appointments.index', [
            'appointments' => $appointments,
            'doctors' => Doctor::orderBy('last_name')->get(),
            'filters' => $filters,
            'isStaff' => $this->isStaff(),
        ]);
    }

    public function create()
    {
        return view('appointments.create', $this->formData());
    }

    public function store(Request $request, AppointmentBooking $booking)
    {
        $data = $this->validateForm($request);

        if (! $this->isStaff()) {
            $data['user_id'] = (string) Auth::id();
        }

        $appointment = $booking->save($data, Auth::user());

        return redirect()->route('appointments.show', $appointment)
            ->with('success', "Appointment {$appointment->appointment_code} booked. It is waiting for the admin's approval.");
    }

    public function show(Appointment $appointment)
    {
        $this->canSee($appointment);
        $appointment->load(['patient', 'doctor', 'approvedBy', 'checkedInBy', 'availedServices.doctorService.service']);

        // Services that can still be added while the patient is at the clinic.
        $addable = collect();
        if ($this->isStaff() && $appointment->hasArrived()) {
            $taken = $appointment->availedServices->pluck('doctorService.service_id');
            $addable = AppointmentBooking::schedulesOf($appointment->doctor_id)
                ->unique('service_id')
                ->whereNotIn('service_id', $taken);
        }

        return view('appointments.show', [
            'appointment' => $appointment,
            'addable' => $addable,
            'isStaff' => $this->isStaff(),
        ]);
    }

    public function edit(Appointment $appointment)
    {
        if (! $appointment->isEditable()) {
            return $this->notEditable($appointment);
        }

        return view('appointments.edit', $this->formData($appointment));
    }

    public function update(Request $request, Appointment $appointment, AppointmentBooking $booking)
    {
        if (! $appointment->isEditable()) {
            return $this->notEditable($appointment);
        }

        $booking->save($this->validateForm($request, $appointment), Auth::user(), $appointment);

        return redirect()->route('appointments.show', $appointment)
            ->with('success', "Appointment {$appointment->appointment_code} updated.".($appointment->isPending() ? ' It is waiting for the admin\'s approval.' : ''));
    }

    // Cancel, no-show or completed. A customer may only cancel their own booking.
    public function updateStatus(Request $request, Appointment $appointment)
    {
        $this->canSee($appointment);

        $status = $request->validate([
            'appointment_status' => ['required', 'string', 'in:completed,cancelled,no_show'],
        ])['appointment_status'];

        abort_if(! $this->isStaff() && $status !== 'cancelled', 403);

        if ($status === 'cancelled') {
            $this->confirmPassword($request);

            if ($appointment->isEditable() && ! $appointment->canBeCancelledBy(Auth::user())) {
                return back()->withErrors(['appointment_status' => 'Customers can cancel only within '.Appointment::CANCEL_MINUTES.' minutes of booking. Please contact the clinic.']);
            }
        }

        $allowed = match ($status) {
            'completed' => $appointment->hasArrived(), // needs a check-in first
            'no_show' => $appointment->isOpen(),       // needs an approved booking
            'cancelled' => $appointment->isEditable(), // pending or approved, not yet arrived
        };

        if (! $allowed) {
            return back()->withErrors(['appointment_status' => "A {$appointment->status_label} appointment cannot be changed to ".str_replace('_', ' ', $status).'.']);
        }

        $appointment->update(['appointment_status' => $status]);

        return back()->with('success', "Appointment {$appointment->appointment_code} marked as {$appointment->status_label}.");
    }

    public function destroy(Request $request, Appointment $appointment)
    {
        $this->confirmPassword($request);
        $appointment->delete(); // its availed services are deleted by the model

        return redirect()->route('appointments.index')
            ->with('success', "Appointment {$appointment->appointment_code} deleted.");
    }

    // Used by the form's JavaScript to show if a slot is free before saving.
    public function availability(Request $request, AppointmentBooking $booking)
    {
        $data = $request->validate([
            'doctor_id' => ['required', 'string'],
            'appointment_date' => ['required', 'date_format:Y-m-d'],
            'start_time' => ['required', 'date_format:H:i'],
            'service_ids' => ['required', 'array'],
            'service_ids.*' => ['string'],
            'ignore' => ['nullable', 'string'],
        ]);

        $slot = $booking->check(
            Doctor::findOrFail($data['doctor_id']),
            $data['appointment_date'],
            $data['start_time'],
            $data['service_ids'],
            $data['ignore'] ?? null,
            $walkIn = $this->isStaff() && $request->boolean('walk_in'),
        );

        return response()->json([
            'problem' => $slot['problem'],
            'end_time' => $slot['end_time'] ? Carbon::parse($slot['end_time'])->format('g:i A') : null,
            'slots_left' => AppointmentBooking::slotsLeft($data['appointment_date'], $data['doctor_id'], $walkIn),
        ]);
    }

    private function validateForm(Request $request, ?Appointment $appointment = null): array
    {
        // An old appointment may keep its own date, but nobody can book a new past date.
        // Admin and staff must also book at least one day ahead.
        $sameDate = $appointment && $request->input('appointment_date') === $appointment->appointment_date;

        $data = $request->validate([
            // Staff choose the customer. Customers always book for themselves.
            'patient_type' => $this->isStaff() ? ['required', 'in:registered,walk_in'] : ['exclude'],
            'user_id' => $this->isStaff() ? ['exclude_if:patient_type,walk_in', 'bail', 'required', 'string', $this->mustBeCustomer()] : ['exclude'],
            'walk_in_name' => $this->isStaff() ? ['exclude_unless:patient_type,walk_in', 'required', 'string', 'max:100'] : ['exclude'],
            'walk_in_contact' => $this->isStaff() ? ['exclude_unless:patient_type,walk_in', 'required', 'string', 'max:20'] : ['exclude'],
            'doctor_id' => ['bail', 'required', 'string', $this->mustExist(Doctor::class)],
            'appointment_date' => ['bail', 'required', 'date_format:Y-m-d', ...($sameDate ? [] : [$this->isStaff() ? 'after:today' : 'after_or_equal:today'])],
            'start_time' => ['required', 'date_format:H:i'],
            'service_ids' => ['required', 'array', 'min:1'],
            'service_ids.*' => ['string'],
            'quantities' => ['nullable', 'array'],
            'quantities.*' => ['nullable', 'integer', 'min:1', 'max:20'],
            'reason_for_visit' => ['required', 'string', 'max:255'],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ], [
            'service_ids.required' => 'Choose at least one service.',
            'appointment_date.after_or_equal' => 'The appointment date cannot be in the past.',
            'appointment_date.after' => 'Appointments must be booked at least one day ahead.',
        ], [
            'user_id' => 'patient',
            'walk_in_name' => 'patient name',
            'walk_in_contact' => 'contact number',
            'doctor_id' => 'doctor',
            'quantities.*' => 'quantity',
        ]);

        // service id => quantity. Prices are never taken from the form.
        $data['services'] = [];
        foreach ($data['service_ids'] as $id) {
            $data['services'][$id] = $data['quantities'][$id] ?? 1;
        }

        return $data;
    }

    private function mustExist(string $model): \Closure
    {
        return function (string $attribute, mixed $value, \Closure $fail) use ($model) {
            if (! $model::find($value)) {
                $fail('The selected :attribute was not found.');
            }
        };
    }

    private function mustBeCustomer(): \Closure
    {
        return function (string $attribute, mixed $value, \Closure $fail) {
            if (User::find($value)?->role !== 'customer') {
                $fail('The selected :attribute was not found.');
            }
        };
    }

    // Everything the create and edit pages need.
    private function formData(?Appointment $appointment = null): array
    {
        $doctors = AppointmentBooking::bookableDoctors();

        // Fees, services, duty hours and leave days per doctor, read by the JavaScript on the form.
        $catalog = $doctors->mapWithKeys(fn ($doctor) => [(string) $doctor->id => [
            'name' => "Dr. {$doctor->last_name}",
            'fee' => (float) ($doctor->consultation_fee ?? 0),
            'duty' => (object) AppointmentBooking::dutyHours($schedules = AppointmentBooking::schedulesOf((string) $doctor->id)),
            'leaves' => (object) AppointmentBooking::leavesOf($doctor, today()->toDateString()),
            'services' => $schedules
                ->groupBy('service_id')
                ->map(fn ($rows, $id) => [
                    'id' => (string) $id,
                    'name' => $rows[0]->service->service_name,
                    'minutes' => $rows[0]->service->duration_minutes ?: 30,
                    'price' => (float) ($rows[0]->service->default_price ?? 0),
                    'days' => $rows->pluck('day_of_week')->filter()->map(fn ($day) => substr($day, 0, 3))->implode(', ') ?: 'Any day',
                ])->values(),
        ]]);

        // On edit, show the prices that were saved when it was booked.
        $booked = $appointment
            ? $appointment->availedServices()->with('doctorService')->get()->filter(fn ($availed) => $availed->doctorService)
            : collect();

        return [
            'appointment' => $appointment,
            'isStaff' => $this->isStaff(),
            'customers' => $this->isStaff() ? User::where('role', 'customer')->orderBy('last_name')->orderBy('first_name')->get() : collect(),
            'doctors' => $doctors,
            'catalog' => $catalog,
            'clinicHours' => AppointmentBooking::dutyHours(),
            'saved' => [
                'doctor_id' => $appointment?->doctor_id,
                'fee' => (float) $appointment?->consultation_fee_at_booking,
                'prices' => (object) $booked->mapWithKeys(fn ($availed) => [$availed->doctorService->service_id => (float) $availed->price_at_booking])->all(),
            ],
            'selected' => old('service_ids', $booked->pluck('doctorService.service_id')->all()),
            'quantities' => (object) old('quantities', $booked->mapWithKeys(fn ($availed) => [$availed->doctorService->service_id => $availed->quantity])->all()),
        ];
    }

    private function customerIdsMatching(string $search): array
    {
        // Every word must match, so "Paolo Navarro" and "Navarro" both work.
        $query = User::where('role', 'customer');
        foreach (preg_split('/\s+/', $search) as $word) {
            $query->where(fn ($query) => $query
                ->where('first_name', 'like', "%$word%")
                ->orWhere('last_name', 'like', "%$word%")
                ->orWhere('email', 'like', "%$word%"));
        }

        return $query->get()->map(fn ($customer) => (string) $customer->id)->all();
    }

    // The user types their own password again before cancelling or deleting.
    private function confirmPassword(Request $request): void
    {
        $request->validate(
            ['password' => ['required', 'string', 'current_password']],
            ['password.current_password' => 'Incorrect password. Nothing was changed.'],
        );
    }

    private function isStaff(): bool
    {
        return in_array(Auth::user()->role, ['admin', 'staff']);
    }

    private function canSee(Appointment $appointment): void
    {
        abort_unless($this->isStaff() || $appointment->user_id === (string) Auth::id(), 403);
    }

    private function notEditable(Appointment $appointment)
    {
        return redirect()->route('appointments.show', $appointment)
            ->withErrors(['appointment_status' => "A {$appointment->status_label} appointment can no longer be edited."]);
    }
}
