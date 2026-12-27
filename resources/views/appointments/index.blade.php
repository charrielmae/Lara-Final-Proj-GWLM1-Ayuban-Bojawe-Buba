@extends('layouts.app')

@section('title', 'Appointments — AHC Medical Clinic')

@section('content')
@php $field = 'w-full px-3 py-2 rounded-xl border border-[#eadfe3] text-sm bg-white text-[#1f1318]'; @endphp

<div class="max-w-6xl mx-auto space-y-6" x-data="{ deleteUrl: null, deleteName: '', cancelUrl: null, cancelName: '' }">
    @include('appointments._header', [
        'title' => $isStaff ? 'Appointments' : 'My Appointments',
        'subtitle' => $isStaff ? 'Book, find and update patient appointments.' : 'See, book and cancel your appointments.',
    ])

    <!-- Search and filters -->
    <form method="GET" action="{{ route('appointments.index') }}"
          class="bg-white dark:bg-[#4A3A40] border border-[#eadfe3] dark:border-[#A83D5A]/40 rounded-2xl p-4 grid sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
        <label class="lg:col-span-2 text-xs font-semibold text-[#735c65] dark:text-[#eadfe3]">Search
            <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" class="{{ $field }} mt-1"
                   placeholder="{{ $isStaff ? 'Patient name, patient code or appointment code' : 'Appointment code' }}">
        </label>
        <label class="text-xs font-semibold text-[#735c65] dark:text-[#eadfe3]">Status
            <select name="status" class="{{ $field }} mt-1">
                <option value="">All</option>
                @foreach (\App\Models\Appointment::STATUSES as $status)
                    <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                @endforeach
            </select>
        </label>
        <label class="text-xs font-semibold text-[#735c65] dark:text-[#eadfe3]">Doctor
            <select name="doctor_id" class="{{ $field }} mt-1">
                <option value="">All</option>
                @foreach ($doctors as $doctor)
                    <option value="{{ $doctor->id }}" @selected(($filters['doctor_id'] ?? '') === (string) $doctor->id)>Dr. {{ $doctor->first_name }} {{ $doctor->last_name }}</option>
                @endforeach
            </select>
        </label>
        <label class="text-xs font-semibold text-[#735c65] dark:text-[#eadfe3]">From
            <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="{{ $field }} mt-1">
        </label>
        <label class="text-xs font-semibold text-[#735c65] dark:text-[#eadfe3]">To
            <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="{{ $field }} mt-1">
        </label>
        <div class="sm:col-span-2 lg:col-span-6 flex items-center gap-3">
            <button class="px-4 py-2 rounded-xl bg-[#6b1d3a] text-white text-sm font-semibold hover:bg-[#54152d]">Apply filters</button>
            <a href="{{ route('appointments.index') }}" class="text-sm font-semibold text-[#6b1d3a] dark:text-[#D98A9B] hover:underline">Clear</a>
            <span class="ml-auto text-sm text-[#735c65] dark:text-[#eadfe3]">{{ $appointments->total() }} found</span>
        </div>
    </form>

    <div class="bg-white dark:bg-[#4A3A40] border border-[#eadfe3] dark:border-[#A83D5A]/40 rounded-2xl overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#faf8f9] dark:bg-[#240A12] border-b border-[#eadfe3] dark:border-[#A83D5A]/40 text-xs uppercase text-[#735c65] dark:text-[#D98A9B]">
                <tr>
                    <th class="px-4 py-3">Code</th>
                    <th class="px-4 py-3">Patient</th>
                    <th class="px-4 py-3">Doctor</th>
                    <th class="px-4 py-3">Date and time</th>
                    <th class="px-4 py-3 text-right">Total</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#eadfe3] dark:divide-[#A83D5A]/40">
                @forelse ($appointments as $appointment)
                    <tr>
                        <td class="px-4 py-3 font-semibold whitespace-nowrap">
                            <a href="{{ route('appointments.show', $appointment) }}" class="text-[#6b1d3a] dark:text-[#D98A9B] hover:underline">{{ $appointment->appointment_code ?? 'No code' }}</a>
                        </td>
                        <td class="px-4 py-3 font-medium">
                            {{ $appointment->patient_name }}
                            @if ($isStaff && ! $appointment->patient_id)
                                <span class="block text-xs font-normal text-[#735c65] dark:text-[#eadfe3]">Online booking</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">{{ $appointment->doctor_name }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            {{ $appointment->date_label }}
                            <span class="block text-xs text-[#735c65] dark:text-[#eadfe3]">{{ $appointment->time_label }}</span>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">₱{{ number_format($appointment->total_fee, 2) }}</td>
                        <td class="px-4 py-3">@include('appointments._status')</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-3 text-xs font-semibold whitespace-nowrap">
                                <a href="{{ route('appointments.show', $appointment) }}" class="text-[#6b1d3a] dark:text-[#D98A9B] hover:underline">View</a>
                                @if ($isStaff && $appointment->isEditable())
                                    <a href="{{ route('appointments.edit', $appointment) }}" class="text-[#6b1d3a] dark:text-[#D98A9B] hover:underline">Edit</a>
                                @endif
                                @if (! $isStaff && $appointment->canBeCancelledBy(auth()->user()))
                                    <button type="button" class="text-red-700 dark:text-red-300 hover:underline"
                                            data-url="{{ route('appointments.status', $appointment) }}"
                                            data-name="{{ $appointment->appointment_code }}"
                                            @click="cancelUrl = $el.dataset.url; cancelName = $el.dataset.name">Cancel</button>
                                @elseif (! $isStaff && $appointment->isEditable())
                                    <span class="font-normal text-[#735c65] dark:text-[#eadfe3]">Locked after {{ \App\Models\Appointment::CANCEL_MINUTES }} min</span>
                                @endif
                                @if (auth()->user()->role === 'admin')
                                    <button type="button" class="text-red-700 dark:text-red-300 hover:underline"
                                            data-url="{{ route('appointments.destroy', $appointment) }}"
                                            data-name="{{ $appointment->appointment_code }} ({{ $appointment->patient_name }})"
                                            @click="deleteUrl = $el.dataset.url; deleteName = $el.dataset.name">Delete</button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-10 text-center text-[#735c65] dark:text-[#eadfe3]">No appointments found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $appointments->links() }}

    @include('appointments._delete')
    @include('appointments._cancel')
</div>
@endsection
