@extends('layouts.app')

@section('title', 'Staff Desk — Frontdesk & Cashier')

@section('content')
<div class="max-w-6xl mx-auto space-y-8" x-data="{ cancelDialog: false, cancelAction: '' }">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#1f1318] dark:text-[#A83D5A]">Staff Desk (Frontdesk & Cashier)</h1>
            <p class="text-sm text-[#735c65]">Manage customer appointments, priority queues, doctor schedules, and transaction history.</p>
        </div>

        <!-- CalendarCaption (mode="single", captionLayout="dropdown") -->
        <div class="relative w-64" x-data="{
            open: false,
            month: new Date().getMonth(),
            year: new Date().getFullYear(),
            selected: '',
            months: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
            get daysInMonth() { return new Date(this.year, this.month + 1, 0).getDate(); },
            get firstDay() { return new Date(this.year, this.month, 1).getDay(); },
            formatDate(d) {
                return this.year + '-' + String(this.month + 1).padStart(2, '0') + '-' + String(d).padStart(2, '0');
            },
            pick(d) {
                this.selected = this.formatDate(d);
                this.open = false;
                $dispatch('toast', { title: 'Date selected', description: this.selected });
            }
        }">
            <label class="block text-xs font-semibold text-[#735c65] dark:text-[#D98A9B] mb-1">Calendar</label>
            <button type="button" @click="open = !open"
                    class="w-full flex items-center gap-2 px-3 py-2 rounded-lg border border-[#eadfe3] dark:border-[#A83D5A]/40 bg-white dark:bg-[#4A3A40] text-xs text-left font-normal text-[#1f1318] dark:text-white">
                <svg class="w-4 h-4 text-[#735c65] dark:text-[#D98A9B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span x-text="selected || 'Pick a date'"></span>
            </button>
            <div x-show="open" @click.away="open = false"
                 class="absolute right-0 mt-2 w-64 rounded-lg border border-[#eadfe3] dark:border-[#A83D5A]/40 bg-white dark:bg-[#4A3A40] p-3 shadow-lg z-40"
                 style="display: none;">
                <div class="flex items-center justify-between gap-2 mb-3">
                    <select x-model.number="month" class="text-xs font-semibold text-[#1f1318] dark:text-white border border-[#eadfe3] dark:border-[#A83D5A]/40 rounded-md px-2 py-1 bg-white dark:bg-[#240A12]">
                        <template x-for="(m, idx) in months" :key="idx">
                            <option :value="idx" x-text="m"></option>
                        </template>
                    </select>
                    <select x-model.number="year" class="text-xs font-semibold text-[#1f1318] dark:text-white border border-[#eadfe3] dark:border-[#A83D5A]/40 rounded-md px-2 py-1 bg-white dark:bg-[#240A12]">
                        <template x-for="y in [year - 1, year, year + 1, year + 2]" :key="y">
                            <option :value="y" x-text="y"></option>
                        </template>
                    </select>
                </div>
                <div class="grid grid-cols-7 text-center text-[11px] font-medium text-[#735c65] dark:text-[#D98A9B] mb-1">
                    <span>Su</span><span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span>
                </div>
                <div class="grid grid-cols-7 gap-1 text-center text-xs">
                    <template x-for="blank in firstDay" :key="'b' + blank">
                        <span></span>
                    </template>
                    <template x-for="d in daysInMonth" :key="d">
                        <button type="button" @click="pick(d)"
                                class="h-7 w-7 mx-auto rounded-md flex items-center justify-center transition"
                                :class="selected === formatDate(d) ? 'bg-[#6b1d3a] dark:bg-[#A83D5A] text-white font-bold' : 'text-[#1f1318] dark:text-white hover:bg-[#f9eef2] dark:hover:bg-[#240A12]'"
                                x-text="d">
                        </button>
                    </template>
                </div>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="p-3.5 rounded-xl bg-green-50 border border-green-200 text-green-800 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- 1. Customer Appointments & Priority Queue Management -->
    <section class="bg-white dark:bg-[#4A3A40] border border-[#eadfe3] dark:border-[#A83D5A]/40 rounded-2xl overflow-hidden transition-shadow duration-200 hover:shadow-[0_10px_25px_-5px_rgba(0,0,0,0.45)]">
        <div class="px-6 py-4 border-b border-[#eadfe3]">
            <h2 class="text-base font-bold text-[#1f1318] dark:text-[#A83D5A]">Customer Appointments & Queue Management</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#faf8f9] dark:bg-[#240A12] border-b border-[#eadfe3] dark:border-[#A83D5A]/40 text-xs uppercase text-[#735c65] dark:text-[#D98A9B]">
                    <tr>
                        <th class="px-5 py-3">Customer</th>
                        <th class="px-5 py-3">Doctor</th>
                        <th class="px-5 py-3">Date & Time</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Doctor Remarks</th>
                        <th class="px-5 py-3">Queue / Priority</th>
                        <th class="px-5 py-3 text-right">No-Show Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#eadfe3]">
                    @forelse ($appointments as $appointment)
                        <tr>
                            <td class="px-5 py-3.5 font-medium">
                                {{ $appointment->user?->first_name }} {{ $appointment->user?->last_name }}
                                @if ($appointment->priority_type)
                                    <span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">
                                        {{ $appointment->priority_type }}
                                    </span>
                                @endif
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
                            <td class="px-5 py-3.5 text-xs text-[#735c65] dark:text-slate-200 max-w-[200px]">
                                {{ $appointment->remarks ?: '—' }}
                            </td>
                            <td class="px-5 py-3.5">
                                <form method="POST" action="{{ route('staff.appointments.queue', $appointment->id) }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <label class="text-[11px] text-[#735c65]">Q:</label>
                                    <input type="number" name="queue_number" min="1" value="{{ $appointment->queue_number ?? 1 }}"
                                           class="w-16 px-2 py-1 rounded-lg border border-[#eadfe3] text-xs">
                                    <label class="text-[11px] text-[#735c65]">P:</label>
                                    <input type="number" name="priority_number" min="0" value="{{ $appointment->priority_number ?? 0 }}"
                                           class="w-16 px-2 py-1 rounded-lg border border-[#eadfe3] text-xs">
                                    <button type="submit"
                                            class="px-2.5 py-1 rounded-lg bg-[#6b1d3a] text-white text-xs font-semibold hover:bg-[#54152d]">
                                        Set
                                    </button>
                                </form>
                            </td>
                            <td class="px-5 py-3.5 text-right space-x-2">
                                @if ($appointment->appointment_status === 'pending')
                                    <form method="POST" action="{{ route('staff.appointments.approve', $appointment->id) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-xs font-semibold text-emerald-700 dark:text-emerald-400 hover:underline">
                                            Approve
                                        </button>
                                    </form>
                                @endif
                                @if ($appointment->appointment_status !== 'cancelled')
                                    <button type="button"
                                            @click="cancelDialog = true; cancelAction = '{{ route('staff.appointments.cancel', $appointment->id) }}'"
                                            class="text-xs font-semibold text-red-700 hover:underline">
                                        Cancel (No-Show)
                                    </button>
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
    <section class="bg-white dark:bg-[#4A3A40] border border-[#eadfe3] dark:border-[#A83D5A]/40 rounded-2xl overflow-hidden transition-shadow duration-200 hover:shadow-[0_10px_25px_-5px_rgba(0,0,0,0.45)]">
        <div class="px-6 py-4 border-b border-[#eadfe3] dark:border-[#A83D5A]/40">
            <h2 class="text-base font-bold text-[#1f1318] dark:text-[#A83D5A]">Doctors' Schedule</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#faf8f9] dark:bg-[#240A12] border-b border-[#eadfe3] dark:border-[#A83D5A]/40 text-xs uppercase text-[#735c65] dark:text-[#D98A9B]">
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
    <section class="bg-white dark:bg-[#4A3A40] border border-[#eadfe3] dark:border-[#A83D5A]/40 rounded-2xl overflow-hidden transition-shadow duration-200 hover:shadow-[0_10px_25px_-5px_rgba(0,0,0,0.45)]">
        <div class="px-6 py-4 border-b border-[#eadfe3] dark:border-[#A83D5A]/40">
            <h2 class="text-base font-bold text-[#1f1318] dark:text-[#A83D5A]">Customer Transaction History</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#faf8f9] dark:bg-[#240A12] border-b border-[#eadfe3] dark:border-[#A83D5A]/40 text-xs uppercase text-[#735c65] dark:text-[#D98A9B]">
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
    <!-- AlertDialogSmall for No-Show Cancellation -->
    <div x-show="cancelDialog" class="fixed inset-0 bg-slate-900/50 flex items-center justify-center p-4 z-50" style="display: none;">
        <div @click.away="cancelDialog = false" class="bg-white rounded-xl max-w-sm w-full p-6 shadow-xl border border-slate-200">
            <h3 class="text-base font-bold text-slate-900">Cancel missed appointment?</h3>
            <p class="text-xs text-slate-500 mt-1.5">This will mark the customer as a no-show and notify them to book the next appointment.</p>
            <div class="flex justify-end gap-2 mt-5">
                <button type="button" @click="cancelDialog = false"
                        class="px-3.5 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    Don't cancel
                </button>
                <form :action="cancelAction" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                            class="px-3.5 py-2 rounded-lg bg-red-700 text-white text-xs font-semibold hover:bg-red-800">
                        Confirm Cancel
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
