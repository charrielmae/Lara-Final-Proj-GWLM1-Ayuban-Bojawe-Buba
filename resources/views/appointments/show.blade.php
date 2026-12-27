@extends('layouts.app')

@section('title', 'Appointment details — AHC Medical Clinic')

@section('content')
@php
    $card = 'bg-white dark:bg-[#4A3A40] border border-[#eadfe3] dark:border-[#A83D5A]/40 rounded-2xl p-6';
    $button = 'px-4 py-2 rounded-xl border border-[#6b1d3a] dark:border-[#D98A9B] text-[#6b1d3a] dark:text-[#D98A9B] text-sm font-semibold';
    $isAdmin = auth()->user()->role === 'admin';
    $details = [
        'Patient' => $appointment->patient_name.($appointment->patient->email ? " ({$appointment->patient->email})" : ''),
        'Booking type' => $appointment->isWalkIn() ? 'Walk-in' : 'Registered customer',
        'Contact number' => $appointment->patient->phone_number ?: 'None',
        'Doctor' => $appointment->doctor_name,
        'Date' => $appointment->date_label,
        'Time' => $appointment->time_label,
        'Reason for visit' => $appointment->reason_for_visit ?? 'Not given',
        'Remarks' => $appointment->remarks ?: 'None',
        'Approved' => $appointment->isPending() || ! $appointment->approved_at
            ? 'Not yet'
            : $appointment->approved_at->format('M j, g:i A').' by '.trim($appointment->approvedBy?->first_name.' '.$appointment->approvedBy?->last_name),
        'Queue number' => $appointment->queue_number ?? 'Given at check-in',
        'Checked in' => $appointment->checked_in_at
            ? $appointment->checked_in_at->format('M j, g:i A').' by '.trim($appointment->checkedInBy?->first_name.' '.$appointment->checkedInBy?->last_name)
            : 'Not yet',
    ];
@endphp

<div class="max-w-6xl mx-auto space-y-6" x-data="{ deleteUrl: null, deleteName: '', cancelUrl: null, cancelName: '' }">
    @include('appointments._header', [
        'title' => $appointment->appointment_code ?? 'Appointment',
        'subtitle' => 'Appointment details',
    ])

    <div class="grid lg:grid-cols-2 gap-6 items-start">
        <section class="{{ $card }}">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-bold">Visit</h2>
                @include('appointments._status')
            </div>
            <dl class="space-y-3 text-sm">
                @foreach ($details as $name => $value)
                    <div class="grid grid-cols-3 gap-3">
                        <dt class="text-[#735c65] dark:text-[#eadfe3]">{{ $name }}</dt>
                        <dd class="col-span-2 font-medium break-words">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>

        <section class="{{ $card }}">
            <h2 class="font-bold mb-4">Services and fees</h2>
            <table class="w-full text-sm">
                <tbody class="divide-y divide-[#eadfe3] dark:divide-[#A83D5A]/40">
                    <tr>
                        <td class="py-2.5">Consultation fee</td>
                        <td class="py-2.5 text-right">₱{{ number_format((float) $appointment->consultation_fee_at_booking, 2) }}</td>
                    </tr>
                    @foreach ($appointment->availedServices as $availed)
                        <tr>
                            <td class="py-2.5">
                                {{ $availed->doctorService?->service?->service_name ?? 'Service removed' }}
                                <span class="block text-xs text-[#735c65] dark:text-[#eadfe3]">
                                    ₱{{ number_format((float) $availed->price_at_booking, 2) }} x {{ $availed->quantity }}{{ $availed->service_remarks ? '. '.$availed->service_remarks : '' }}
                                </span>
                                @if ($isAdmin && $appointment->hasArrived())
                                    <form method="POST" action="{{ route('availed-services.destroy', $availed->id) }}" onsubmit="return confirm('Remove this service?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-xs font-semibold text-red-700 dark:text-red-300 hover:underline">Remove</button>
                                    </form>
                                @endif
                            </td>
                            <td class="py-2.5 text-right align-top">₱{{ number_format($availed->subtotal, 2) }}</td>
                        </tr>
                    @endforeach
                    <tr class="font-bold">
                        <td class="py-2.5">Total</td>
                        <td class="py-2.5 text-right">₱{{ number_format($appointment->total_fee, 2) }}</td>
                    </tr>
                </tbody>
            </table>

            @if ($addable->isNotEmpty())
                <form method="POST" action="{{ route('availed-services.store') }}" class="mt-4 pt-4 border-t border-[#eadfe3] dark:border-[#A83D5A]/40 flex flex-wrap gap-2">
                    @csrf
                    <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
                    <select name="doctor_services_id" required aria-label="Service to add" class="flex-1 min-w-[10rem] px-3 py-2 rounded-xl border border-[#eadfe3] text-sm bg-white text-[#1f1318]">
                        <option value="">Add a service</option>
                        @foreach ($addable as $schedule)
                            <option value="{{ $schedule->id }}">{{ $schedule->service->service_name }} (₱{{ number_format((float) ($schedule->service->default_price ?? 0), 2) }})</option>
                        @endforeach
                    </select>
                    <input type="number" name="quantity" value="1" min="1" max="20" aria-label="Quantity" class="w-16 px-2 py-2 rounded-xl border border-[#eadfe3] text-sm bg-white text-[#1f1318]">
                    <button class="{{ $button }}">Add</button>
                </form>
            @endif
        </section>
    </div>

    <div class="flex flex-wrap items-center gap-3">
        @if ($isAdmin && $appointment->isPending())
            @include('appointments._approve')
        @endif
        @if ($isStaff && $appointment->canCheckIn())
            <form method="POST" action="{{ route('appointments.checkin', $appointment) }}">
                @csrf
                <button class="px-4 py-2 rounded-xl bg-[#6b1d3a] text-white text-sm font-semibold hover:bg-[#54152d]">Check in</button>
            </form>
        @endif
        @if ($isStaff && $appointment->isEditable())
            <a href="{{ route('appointments.edit', $appointment) }}" class="{{ $button }}">Edit or reschedule</a>
        @endif
        @if ($isStaff && $appointment->checked_in_at)
            <a href="{{ route('appointments.slip', $appointment) }}" target="_blank" class="{{ $button }}">Print slip</a>
        @endif

        <form method="POST" action="{{ route('appointments.status', $appointment) }}" class="flex flex-wrap gap-3">
            @csrf
            @method('PATCH')
            @if ($isStaff && $appointment->hasArrived())
                <button name="appointment_status" value="completed" class="{{ $button }}">Mark completed</button>
            @endif
            @if ($isStaff && $appointment->isOpen())
                <button name="appointment_status" value="no_show" class="{{ $button }}">Mark no-show</button>
            @endif
        </form>

        @if ($appointment->canBeCancelledBy(auth()->user()))
            <button type="button" class="{{ $button }}"
                    data-url="{{ route('appointments.status', $appointment) }}" data-name="{{ $appointment->appointment_code }}"
                    @click="cancelUrl = $el.dataset.url; cancelName = $el.dataset.name">Cancel appointment</button>
        @elseif ($appointment->isEditable())
            <p class="text-sm">Online cancelling closes {{ \App\Models\Appointment::CANCEL_MINUTES }} minutes after booking. Please contact the clinic.</p>
        @endif

        @if ($isAdmin)
            <button type="button" class="px-4 py-2 rounded-xl bg-red-700 text-white text-sm font-semibold hover:bg-red-800"
                    data-url="{{ route('appointments.destroy', $appointment) }}" data-name="{{ $appointment->appointment_code }} ({{ $appointment->patient_name }})"
                    @click="deleteUrl = $el.dataset.url; deleteName = $el.dataset.name">Delete</button>
        @endif
    </div>

    @include('appointments._delete')
    @include('appointments._cancel')
    @include('appointments._checked_in')
</div>
@endsection
