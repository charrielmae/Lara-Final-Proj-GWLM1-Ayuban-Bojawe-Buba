@extends('layouts.app')

@section('title', 'Appointments — AHC Medical Clinic')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-[#1f1318] dark:text-[#A83D5A]">
            {{ auth()->user()->role === 'admin' ? 'All Appointments' : 'My Appointments' }}
        </h1>
        <p class="text-sm text-[#735c65]">Book and manage clinic appointments stored in MongoDB.</p>
    </div>

    @if (session('success'))
        <div class="p-3.5 rounded-xl bg-green-50 border border-green-200 text-green-800 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Book Appointment Form -->
    <div class="bg-white dark:bg-[#4A3A40] border border-[#eadfe3] dark:border-[#A83D5A]/40 rounded-2xl p-6 transition-shadow duration-200 hover:shadow-[0_10px_25px_-5px_rgba(0,0,0,0.45)]">
        <h2 class="text-base font-bold mb-4">Book an Appointment</h2>
        <form method="POST" action="{{ route('appointments.store') }}" class="grid md:grid-cols-3 gap-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-[#735c65] mb-1">Doctor</label>
                <select name="doctor_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#eadfe3] text-sm bg-white">
                    <option value="">Select a doctor</option>
                    @foreach ($doctors as $doctor)
                        <option value="{{ $doctor->id }}">Dr. {{ $doctor->first_name }} {{ $doctor->last_name }} ({{ $doctor->specialization }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#735c65] mb-1">Date</label>
                <input type="date" name="appointment_date" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#eadfe3] text-sm">
            </div>

            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-xs font-semibold text-[#735c65] mb-1">Start Time</label>
                    <input type="time" name="start_time" required
                           class="w-full px-3 py-2.5 rounded-xl border border-[#eadfe3] text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#735c65] mb-1">End Time</label>
                    <input type="time" name="end_time" required
                           class="w-full px-3 py-2.5 rounded-xl border border-[#eadfe3] text-sm">
                </div>
            </div>

            <div class="md:col-span-3">
                <label class="block text-xs font-semibold text-[#735c65] mb-1">Remarks</label>
                <input type="text" name="remarks" placeholder="Optional remarks"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#eadfe3] text-sm">
            </div>

            <div class="md:col-span-3">
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-[#6b1d3a] text-white text-sm font-semibold hover:bg-[#54152d] transition">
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
                            <form method="POST" action="{{ route('appointments.destroy', $appointment->id) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-red-700 hover:underline">Cancel</button>
                            </form>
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
</div>
@endsection
