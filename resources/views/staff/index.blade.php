@extends('layouts.app')

@section('title', 'Staff Desk — Frontdesk & Cashier')

@section('content')
<div class="max-w-6xl mx-auto space-y-8">
    <div>
        <h1 class="text-2xl font-extrabold text-[#1f1318]">Staff Desk (Frontdesk & Cashier)</h1>
        <p class="text-sm text-[#735c65]">Manage customer appointments, priority queues, doctor schedules, and transaction history.</p>
    </div>

    @if (session('success'))
        <div class="p-3.5 rounded-xl bg-green-50 border border-green-200 text-green-800 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- 1. Customer Appointments & Priority Queue Management -->
    <section class="bg-white border border-[#eadfe3] rounded-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-[#eadfe3]">
            <h2 class="text-base font-bold text-[#1f1318]">Customer Appointments & Queue Management</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#faf8f9] border-b border-[#eadfe3] text-xs uppercase text-[#735c65]">
                    <tr>
                        <th class="px-5 py-3">Customer</th>
                        <th class="px-5 py-3">Doctor</th>
                        <th class="px-5 py-3">Date & Time</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Queue / Priority</th>
                        <th class="px-5 py-3 text-right">No-Show Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#eadfe3]">
                    @forelse ($appointments as $appointment)
                        <tr>
                            <td class="px-5 py-3.5 font-medium">
                                {{ $appointment->user?->first_name }} {{ $appointment->user?->last_name }}
                            </td>
                            <td class="px-5 py-3.5">
                                Dr. {{ $appointment->doctor?->first_name }} {{ $appointment->doctor?->last_name }}
                            </td>
                            <td class="px-5 py-3.5 text-[#735c65]">
                                {{ $appointment->appointment_date }} ({{ $appointment->start_time }} - {{ $appointment->end_time }})
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                                    {{ $appointment->appointment_status === 'cancelled' ? 'bg-red-50 text-red-700' : 'bg-[#f9eef2] text-[#6b1d3a]' }}">
                                    {{ ucfirst($appointment->appointment_status) }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5">
                                <form method="POST" action="{{ route('staff.appointments.queue', $appointment->id) }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <label class="text-[11px] text-[#735c65]">Q:</label>
                                    <input type="number" name="queue_number" min="1" value="{{ $appointment->queue_number ?? 1 }}"
                                           class="w-16 px-2 py-1 rounded-lg border border-[#eadfe3] text-xs">
                                    <label class="text-[11px] text-[#735c65]">P:</label>
                                    <input type="number" name="priority_number" min="1" value="{{ $appointment->priority_number ?? 1 }}"
                                           class="w-16 px-2 py-1 rounded-lg border border-[#eadfe3] text-xs">
                                    <button type="submit"
                                            class="px-2.5 py-1 rounded-lg bg-[#6b1d3a] text-white text-xs font-semibold hover:bg-[#54152d]">
                                        Set
                                    </button>
                                </form>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                @if ($appointment->appointment_status !== 'cancelled')
                                    <form method="POST" action="{{ route('staff.appointments.cancel', $appointment->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-xs font-semibold text-red-700 hover:underline">
                                            Cancel (No-Show)
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-[#735c65]">Cancelled</span>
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
    </section>

    <!-- 2. Doctors' Schedule -->
    <section class="bg-white border border-[#eadfe3] rounded-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-[#eadfe3]">
            <h2 class="text-base font-bold text-[#1f1318]">Doctors' Schedule</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#faf8f9] border-b border-[#eadfe3] text-xs uppercase text-[#735c65]">
                    <tr>
                        <th class="px-5 py-3">Doctor</th>
                        <th class="px-5 py-3">Service</th>
                        <th class="px-5 py-3">Day</th>
                        <th class="px-5 py-3">Hours</th>
                        <th class="px-5 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#eadfe3]">
                    @forelse ($doctorSchedules as $sched)
                        <tr>
                            <td class="px-5 py-3.5 font-medium">Dr. {{ $sched->doctor?->first_name }} {{ $sched->doctor?->last_name }}</td>
                            <td class="px-5 py-3.5">{{ $sched->service?->service_name ?? 'General' }}</td>
                            <td class="px-5 py-3.5">{{ $sched->day_of_week ?? '—' }}</td>
                            <td class="px-5 py-3.5 text-[#735c65]">{{ $sched->avail_start_time }} - {{ $sched->avail_end_time }}</td>
                            <td class="px-5 py-3.5">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-[#f9eef2] text-[#6b1d3a]">
                                    {{ ucfirst($sched->availability_status ?? 'available') }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-[#735c65]">No doctor schedules configured yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- 3. Customer Transaction History -->
    <section class="bg-white border border-[#eadfe3] rounded-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-[#eadfe3]">
            <h2 class="text-base font-bold text-[#1f1318]">Customer Transaction History</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#faf8f9] border-b border-[#eadfe3] text-xs uppercase text-[#735c65]">
                    <tr>
                        <th class="px-5 py-3">Customer</th>
                        <th class="px-5 py-3">Service</th>
                        <th class="px-5 py-3">Qty</th>
                        <th class="px-5 py-3">Price</th>
                        <th class="px-5 py-3">Total</th>
                        <th class="px-5 py-3">Remarks</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#eadfe3]">
                    @forelse ($transactions as $tx)
                        <tr>
                            <td class="px-5 py-3.5 font-medium">
                                {{ $tx->appointment?->user?->first_name }} {{ $tx->appointment?->user?->last_name }}
                            </td>
                            <td class="px-5 py-3.5">{{ $tx->doctorService?->service?->service_name ?? 'Service' }}</td>
                            <td class="px-5 py-3.5">{{ $tx->quantity }}</td>
                            <td class="px-5 py-3.5">₱{{ number_format((float) $tx->price_at_booking, 2) }}</td>
                            <td class="px-5 py-3.5 font-bold text-[#6b1d3a]">
                                ₱{{ number_format((float) $tx->price_at_booking * (int) $tx->quantity, 2) }}
                            </td>
                            <td class="px-5 py-3.5 text-[#735c65]">{{ $tx->service_remarks ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-[#735c65]">No transactions recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
