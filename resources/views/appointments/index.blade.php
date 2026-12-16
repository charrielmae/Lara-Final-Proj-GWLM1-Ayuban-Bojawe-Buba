@extends('layouts.app')

@section('title', 'Appointments — Burgundy Suite Clinic')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-[#1f1318]">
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
    <div class="bg-white border border-[#eadfe3] rounded-2xl p-6">
        <h2 class="text-base font-bold mb-4">Book an Appointment</h2>
        <form method="POST" action="{{ route('appointments.store') }}" class="grid md:grid-cols-2 gap-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-[#735c65] mb-1">Doctor</label>
                <select name="doctor_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#eadfe3] text-sm bg-white">
                    <option value="">Select a doctor</option>
                    @foreach ($doctors as $doctor)
                        <option value="{{ $doctor->id }}">{{ $doctor->name }} ({{ $doctor->specialty }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#735c65] mb-1">Service</label>
                <select name="service_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#eadfe3] text-sm bg-white">
                    <option value="">Select a service</option>
                    @foreach ($services as $service)
                        <option value="{{ $service->id }}">{{ $service->name }} — ₱{{ number_format($service->price, 2) }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#735c65] mb-1">Date & Time</label>
                <input type="datetime-local" name="appointment_date" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#eadfe3] text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#735c65] mb-1">Notes</label>
                <input type="text" name="notes" placeholder="Optional notes"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#eadfe3] text-sm">
            </div>

            <div class="md:col-span-2">
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-[#6b1d3a] text-white text-sm font-semibold hover:bg-[#54152d] transition">
                    Book Appointment
                </button>
            </div>
        </form>
    </div>

    <!-- Appointments List -->
    <div class="bg-white border border-[#eadfe3] rounded-2xl overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#faf8f9] border-b border-[#eadfe3] text-xs uppercase text-[#735c65]">
                <tr>
                    <th class="px-5 py-3">Patient</th>
                    <th class="px-5 py-3">Doctor</th>
                    <th class="px-5 py-3">Service</th>
                    <th class="px-5 py-3">Date</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#eadfe3]">
                @forelse ($appointments as $appointment)
                    <tr>
                        <td class="px-5 py-3.5 font-medium">{{ $appointment->patient_name }}</td>
                        <td class="px-5 py-3.5">{{ $appointment->doctor_name }}</td>
                        <td class="px-5 py-3.5">{{ $appointment->service_name }}</td>
                        <td class="px-5 py-3.5 text-[#735c65]">{{ $appointment->appointment_date }}</td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-[#f9eef2] text-[#6b1d3a]">
                                {{ ucfirst($appointment->status) }}
                            </span>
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
