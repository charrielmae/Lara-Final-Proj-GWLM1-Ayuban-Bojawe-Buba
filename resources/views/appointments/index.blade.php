@extends('layouts.app')

@section('title', 'Appointments — AHC Medical Clinic')

@section('content')
<div class="max-w-5xl mx-auto space-y-6" x-data="{ cancelModal: false, cancelAction: '' }">
    <div>
        <h1 class="text-2xl font-extrabold text-[#1f1318] dark:text-[#A83D5A]">
            {{ auth()->user()->role === 'admin' ? 'All Appointments' : 'My Appointments' }}
        </h1>
        <p class="text-sm text-[#735c65]">Book and manage clinic appointments stored in MongoDB.</p>
    </div>

    @if ($errors->any())
        <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    @if (session('success'))
        <div class="p-3.5 rounded-xl bg-green-50 border border-green-200 text-green-800 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Book Appointment Form -->
    <div class="bg-white dark:bg-[#4A3A40] border border-[#eadfe3] dark:border-[#A83D5A]/40 rounded-2xl p-6 transition-shadow duration-200 hover:shadow-[0_10px_25px_-5px_rgba(0,0,0,0.45)]">
        <h2 class="text-base font-bold mb-4">Book an Appointment</h2>
        <form method="POST" action="{{ route('appointments.store') }}"
              x-data="{
                  date: '{{ old('appointment_date') }}',
                  start: '{{ old('start_time') }}',
                  end: '{{ old('end_time') }}',
                  get day() { return this.date ? new Date(this.date + 'T00:00:00').getDay() : null; },
                  get timeError() {
                      if (this.day === 0) return 'Clinic is closed on Sundays.';
                      if (!this.start || !this.end) return '';
                      if (this.start >= this.end) return 'End time must be after start time.';
                      const morning = this.start >= '08:00' && this.end <= '11:30';
                      const afternoon = this.start >= '13:00' && this.end <= '16:30';
                      if (this.day === 6 && !morning) return 'Saturday hours: 8:00 AM – 11:30 AM only.';
                      if (this.day >= 1 && this.day <= 5 && !morning && !afternoon) return 'Weekday hours: 8:00 AM – 11:30 AM or 1:00 PM – 4:30 PM.';
                      return '';
                  }
              }"
              class="grid md:grid-cols-3 gap-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-[#735c65] mb-1">Doctor</label>
                <select name="doctor_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#eadfe3] text-sm bg-white">
                    <option value="">Select a doctor</option>
                    @foreach ($doctors as $doctor)
                        <option value="{{ $doctor->id }}">
                            Dr. {{ $doctor->first_name }} {{ $doctor->last_name }} ({{ $doctor->specialization }}) — {{ $doctorSlots[(string) $doctor->id] ?? 20 }}/20 slots left today
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#735c65] mb-1">Date</label>
                <input type="date" name="appointment_date" x-model="date" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#eadfe3] text-sm">
            </div>

            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-xs font-semibold text-[#735c65] mb-1">Start Time</label>
                    <input type="time" name="start_time" x-model="start" min="08:00" :max="day === 6 ? '11:30' : '16:30'" required
                           class="w-full px-3 py-2.5 rounded-xl border border-[#eadfe3] text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#735c65] mb-1">End Time</label>
                    <input type="time" name="end_time" x-model="end" min="08:00" :max="day === 6 ? '11:30' : '16:30'" required
                           class="w-full px-3 py-2.5 rounded-xl border border-[#eadfe3] text-sm">
                </div>
            </div>

            <div class="md:col-span-3">
                <label class="block text-xs font-semibold text-[#735c65] mb-1">Remarks</label>
                <input type="text" name="remarks" placeholder="Optional remarks"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#eadfe3] text-sm">
            </div>

            <div class="md:col-span-3">
                <p class="text-[11px] text-[#735c65] dark:text-[#D98A9B] mb-2">
                    Booking Hours — Weekdays: 8:00 AM – 11:30 AM &amp; 1:00 PM – 4:30 PM | Saturday: 8:00 AM – 11:30 AM (Closed Sundays &amp; 12:00 PM – 1:00 PM)
                </p>
                <p x-show="timeError" x-text="timeError" class="text-xs font-semibold text-red-600 mb-2"></p>
                <button type="submit" :disabled="Boolean(timeError)"
                        :class="timeError ? 'opacity-50 cursor-not-allowed' : 'hover:bg-[#54152d]'"
                        class="px-5 py-2.5 rounded-xl bg-[#6b1d3a] text-white text-sm font-semibold transition">
                    Book Appointment
                </button>
            </div>
        </form>
    </div>

    <!-- Appointments List -->
    <div class="bg-white dark:bg-[#4A3A40] border border-[#eadfe3] dark:border-[#A83D5A]/40 rounded-2xl overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#faf8f9] border-b border-[#eadfe3] text-xs uppercase text-[#735c65]">
                <tr>
                    <th class="px-5 py-3">Queue #</th>
                    <th class="px-5 py-3">Patient</th>
                    <th class="px-5 py-3">Doctor</th>
                    <th class="px-5 py-3">Date & Time</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#eadfe3]">
                @forelse ($appointments as $appointment)
                    <tr>
                        <td class="px-5 py-3.5 font-bold text-[#6b1d3a]">#{{ $appointment->queue_number }}</td>
                        <td class="px-5 py-3.5 font-medium">{{ $appointment->user?->first_name }} {{ $appointment->user?->last_name }}</td>
                        <td class="px-5 py-3.5">Dr. {{ $appointment->doctor?->first_name }} {{ $appointment->doctor?->last_name }}</td>
                        <td class="px-5 py-3.5 text-[#735c65]">{{ $appointment->appointment_date }} ({{ $appointment->start_time }} - {{ $appointment->end_time }})</td>
                        <td class="px-5 py-3.5">
                            @if ($appointment->appointment_status === 'cancelled')
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-700">
                                    Cannot be done, booked next appointment
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-[#f9eef2] text-[#6b1d3a]">
                                    {{ ucfirst($appointment->appointment_status) }}
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            @php
                                $canCancel = in_array(auth()->user()->role, ['admin', 'staff'])
                                    || ($appointment->created_at && $appointment->created_at->diffInMinutes(now()) <= 30);
                            @endphp
                            @if ($canCancel)
                                <button type="button"
                                        @click="cancelModal = true; cancelAction = '{{ route('appointments.destroy', $appointment->id) }}'"
                                        class="text-xs font-semibold text-red-700 hover:underline">
                                    Cancel
                                </button>
                            @else
                                <span class="text-xs text-[#735c65]">Locked (&gt;30m)</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-8 text-center text-[#735c65]">No appointments found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <!-- Password Confirmation Modal for Cancellation -->
    <div x-show="cancelModal" class="fixed inset-0 bg-slate-900/50 flex items-center justify-center p-4 z-50" style="display: none;">
        <div @click.away="cancelModal = false" class="bg-white dark:bg-[#4A3A40] border border-[#eadfe3] dark:border-[#A83D5A]/40 rounded-2xl max-w-sm w-full p-6 shadow-xl">
            <h3 class="text-base font-bold text-[#1f1318] dark:text-[#A83D5A]">Confirm Password</h3>
            <p class="text-xs text-[#735c65] dark:text-slate-200 mt-1 mb-4">Enter your password to confirm cancelling this appointment.</p>

            <form :action="cancelAction" method="POST" class="space-y-4">
                @csrf
                @method('DELETE')
                <input type="password" name="password" placeholder="Enter your password" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#eadfe3] dark:border-[#A83D5A]/40 text-sm text-[#1f1318] focus:outline-none focus:border-[#6b1d3a]">
                <div class="flex justify-end gap-2">
                    <button type="button" @click="cancelModal = false"
                            class="px-3.5 py-2 rounded-lg border border-[#eadfe3] text-xs font-semibold text-[#735c65] dark:text-slate-200">
                        Back
                    </button>
                    <button type="submit"
                            class="px-3.5 py-2 rounded-lg bg-red-700 text-white text-xs font-semibold hover:bg-red-800">
                        Confirm Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
