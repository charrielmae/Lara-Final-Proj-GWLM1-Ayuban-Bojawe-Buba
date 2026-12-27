<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CareSync Doctor Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class' };
        if (localStorage.theme === 'dark') document.documentElement.classList.add('dark');
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-[#F9E7B7] dark:bg-[#240A12] text-slate-800 dark:text-white font-sans antialiased transition-colors" x-data="{ remarksModal: false, leaveModal: false, activeAppointment: null, activeRemarks: '', leaveDate: '', leaveRemark: 'On Leave', isRemovingLeave: false }">

<div class="flex min-h-screen">
    <!-- Left Sidebar -->
    <aside class="w-64 bg-white dark:bg-[#4A3A40] border-r border-[#eadfe3] dark:border-[#A83D5A]/40 flex flex-col justify-between p-4 shrink-0 transition-colors">
        <div>
            <div class="flex items-center gap-3 px-2 mb-8">
                <div class="w-11 h-9 rounded-lg bg-[#6b1d3a] text-white flex items-center justify-center font-bold text-xs tracking-tight">
                    A•H•C
                </div>
                <div>
                    <h1 class="font-bold text-[#1f1318] dark:text-[#A83D5A] leading-tight">A•H•C Doctor</h1>
                    <p class="text-xs text-[#735c65] dark:text-[#D98A9B]">Medical Clinic Portal</p>
                </div>
            </div>

            <nav class="space-y-1 text-sm font-medium">
                <a href="{{ route('doctor.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-[#6b1d3a] text-white">
                    <span>Dashboard</span>
                </a>
                <a href="#appointments" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-100">
                    <span>My Appointments</span>
                </a>
                <a href="#appointments" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-100">
                    <span>Queue</span>
                </a>
                <a href="#calendar" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-100">
                    <span>My Calendar</span>
                </a>
                <a href="#services" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-100">
                    <span>My Services</span>
                </a>
                <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-slate-100">
                    <span>Profile</span>
                </a>
            </nav>
        </div>

        <div class="pt-4 border-t border-[#eadfe3] dark:border-[#A83D5A]/40 flex items-center gap-3 px-2">
            <div class="w-9 h-9 rounded-full bg-[#f9eef2] dark:bg-[#240A12] text-[#6b1d3a] dark:text-[#D98A9B] font-bold flex items-center justify-center text-sm">
                {{ substr($doctor->first_name, 0, 1) }}{{ substr($doctor->last_name, 0, 1) }}
            </div>
            <div class="min-w-0">
                <p class="text-sm font-semibold truncate">Dr. {{ $doctor->first_name }} {{ $doctor->last_name }}</p>
                <p class="text-xs text-slate-500 truncate">{{ $doctor->specialization }}</p>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-6 lg:p-8 overflow-x-hidden">
        <!-- Top Bar -->
        <header class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-2xl font-bold text-[#1f1318] dark:text-[#A83D5A]">Good morning, Dr. {{ $doctor->first_name }} {{ $doctor->last_name }}</h2>
                <p class="text-sm text-[#735c65] dark:text-[#D98A9B]">{{ $doctor->specialization }} Department</p>
            </div>

            <div class="flex items-center gap-3">
                <!-- Live Status Toggle -->
                <form action="{{ route('doctor.status.update') }}" method="POST" class="flex items-center bg-white border border-slate-200 rounded-full px-3 py-1.5 shadow-sm">
                    @csrf
                    @method('PATCH')
                    <span class="w-2.5 h-2.5 rounded-full mr-2 {{ $doctor->doctors_status === 'active' ? 'bg-[#6b1d3a]' : 'bg-amber-500' }}"></span>
                    <select name="doctors_status" onchange="this.form.submit()" class="text-xs font-semibold text-slate-700 bg-transparent focus:outline-none cursor-pointer">
                        <option value="active" {{ $doctor->doctors_status === 'active' ? 'selected' : '' }}>Active • Accepting Patients</option>
                        <option value="on_break" {{ $doctor->doctors_status === 'on_break' ? 'selected' : '' }}>On Break</option>
                        <option value="on_leave" {{ $doctor->doctors_status === 'on_leave' ? 'selected' : '' }}>On Leave</option>
                    </select>
                </form>

                <div class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg px-3 py-1.5 text-xs font-medium text-slate-600 dark:text-slate-200 shadow-sm">
                    {{ \Carbon\Carbon::parse($today)->format('l, M d, Y') }}
                </div>

                <button type="button"
                        onclick="document.documentElement.classList.toggle('dark'); localStorage.theme = document.documentElement.classList.contains('dark') ? 'dark' : 'light';"
                        class="px-3 py-1.5 rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs font-semibold text-slate-700 dark:text-slate-200 shadow-sm">
                    🌓
                </button>
            </div>
        </header>

        <!-- Top Bar -->

        <!-- Grid Layout -->
        <div class="grid grid-cols-1 xl:grid-cols-4 gap-6">
            <!-- Left 3 Columns -->
            <div class="xl:col-span-3 space-y-6">
                <!-- Top KPI Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Next in Line Card -->
                    <div class="bg-white dark:bg-[#4A3A40] rounded-xl border border-slate-200 dark:border-[#A83D5A]/40 p-5 shadow-sm flex flex-col justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500 mb-2">Next in Line</p>
                            @if($nextInLine)
                                <span class="inline-block px-3 py-1 rounded-lg bg-teal-50 text-teal-700 text-xl font-bold mb-2">
                                    Queue #{{ str_pad($nextInLine->queue_number, 2, '0', STR_PAD_LEFT) }}
                                </span>
                                <p class="font-semibold text-slate-900">{{ $nextInLine->patient->first_name }} {{ $nextInLine->patient->last_name }}</p>
                                <p class="text-xs text-slate-500">Expected: {{ \Carbon\Carbon::parse($nextInLine->start_time)->format('h:i A') }}</p>
                            @else
                                <p class="text-sm text-slate-400">No patients waiting</p>
                            @endif
                        </div>

                        @if($nextInLine)
                            <form action="{{ route('doctor.appointments.status', $nextInLine) }}" method="POST" class="mt-4">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="appointment_status" value="in_consultation">
                                <button type="submit" class="w-full py-2 rounded-lg bg-[#6b1d3a] hover:bg-[#54152d] text-white text-sm font-semibold transition">
                                    Call Patient
                                </button>
                            </form>
                        @endif
                    </div>

                    <!-- Priority Patient Card -->
                    <div class="bg-white dark:bg-[#4A3A40] rounded-xl border border-slate-200 dark:border-[#A83D5A]/40 p-5 shadow-sm flex flex-col justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500 mb-2">Priority Patient</p>
                            @if($priorityPatient)
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-bold mb-2">
                                    ★ Priority #{{ $priorityPatient->priority_number }}
                                </span>
                                <p class="font-semibold text-slate-900">{{ $priorityPatient->patient->first_name }} {{ $priorityPatient->patient->last_name }}</p>
                                <p class="text-xs text-slate-500 mt-0.5 line-clamp-2">{{ $priorityPatient->remarks ?? 'Priority assigned by admin' }}</p>
                            @else
                                <p class="text-sm text-slate-400">No priority patients</p>
                            @endif
                        </div>
                        @if($priorityPatient)
                            <p class="text-xs text-slate-500 mt-4 pt-3 border-t border-slate-100">
                                Queue #{{ str_pad($priorityPatient->queue_number, 2, '0', STR_PAD_LEFT) }} • Scheduled: {{ \Carbon\Carbon::parse($priorityPatient->start_time)->format('h:i A') }}
                            </p>
                        @endif
                    </div>

                    <!-- Today's Appointments Summary -->
                    <div class="bg-white dark:bg-[#4A3A40] rounded-xl border border-slate-200 dark:border-[#A83D5A]/40 p-5 shadow-sm flex flex-col justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500 mb-2">Today's Appointments</p>
                            <p class="text-3xl font-bold text-slate-900">{{ $stats['total'] }}</p>
                            <p class="text-xs text-slate-500 mt-2">
                                {{ $stats['completed'] }} Completed • {{ $stats['waiting'] }} Waiting • {{ $stats['scheduled'] }} Scheduled
                            </p>
                        </div>
                        <p class="text-xs text-[#6b1d3a] dark:text-[#D98A9B] font-medium mt-4 pt-3 border-t border-slate-100 dark:border-[#A83D5A]/40">
                            Assigned under your account
                        </p>
                    </div>
                </div>

                <!-- Appointments & Queue Table -->
                <section id="appointments" class="bg-white dark:bg-[#4A3A40] rounded-xl border border-slate-200 dark:border-[#A83D5A]/40 shadow-sm overflow-hidden">
                    <div class="p-5 border-b border-slate-200 flex items-center justify-between">
                        <h3 class="text-base font-bold text-slate-900">Today's Queue & Booked Appointments</h3>
                        <span class="text-xs font-medium text-slate-500">All ({{ $stats['total'] }})</span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50 text-slate-500 text-xs uppercase border-b border-slate-200">
                                <tr>
                                    <th class="px-5 py-3">Queue #</th>
                                    <th class="px-4 py-3">Priority</th>
                                    <th class="px-4 py-3">Patient Name</th>
                                    <th class="px-4 py-3">Time Slot</th>
                                    <th class="px-4 py-3">Availed Services</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-5 py-3 text-right">Remarks</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($appointments as $appt)
                                    <tr class="hover:bg-slate-50 transition">
                                        <td class="px-5 py-3.5 font-bold text-slate-700">
                                            #{{ str_pad($appt->queue_number, 2, '0', STR_PAD_LEFT) }}
                                        </td>
                                        <td class="px-4 py-3.5">
                                            @if($appt->priority_number)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                                    ★ Priority #{{ $appt->priority_number }}
                                                </span>
                                            @else
                                                <span class="text-xs text-slate-400">Normal</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3.5 font-medium text-slate-900">
                                            {{ $appt->patient->first_name }} {{ $appt->patient->last_name }}
                                        </td>
                                        <td class="px-4 py-3.5 text-xs text-slate-600 whitespace-nowrap">
                                            {{ \Carbon\Carbon::parse($appt->start_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($appt->end_time)->format('h:i A') }}
                                        </td>
                                        <td class="px-4 py-3.5 text-slate-600">
                                            {{ $appt->availedServices->map(fn($as) => $as->doctorService->service->service_name ?? '')->filter()->implode(', ') ?: '—' }}
                                        </td>
                                        <td class="px-4 py-3.5">
                                            @php
                                                $statusClasses = [
                                                    'in_consultation' => 'bg-teal-100 text-teal-800',
                                                    'waiting' => 'bg-sky-100 text-sky-800',
                                                    'priority_waiting' => 'bg-amber-100 text-amber-800',
                                                    'scheduled' => 'bg-slate-100 text-slate-700',
                                                    'completed' => 'bg-emerald-100 text-emerald-800',
                                                    'cancelled' => 'bg-rose-100 text-rose-800',
                                                ];
                                            @endphp
                                            <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $statusClasses[$appt->appointment_status] ?? 'bg-slate-100 text-slate-700' }}">
                                                {{ ucwords(str_replace('_', ' ', $appt->appointment_status)) }}
                                            </span>
                                        </td>
                                        <td class="px-5 py-3.5 text-right">
                                            <button
                                                @click="remarksModal = true; activeAppointment = @js($appt->id); activeRemarks = @js($appt->remarks ?? '')"
                                                class="px-3 py-1 rounded-md bg-[#6b1d3a] hover:bg-[#54152d] text-white text-xs font-medium">
                                                Remarks
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-5 py-8 text-center text-slate-400">
                                            No appointments booked for today.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>

            <!-- Right Sidebar Column (Calendar & Services) -->
            <div class="space-y-6">
                <!-- My Calendar Card -->
                <section id="calendar" class="bg-white dark:bg-[#4A3A40] rounded-xl border border-slate-200 dark:border-[#A83D5A]/40 p-5 shadow-sm"
                    x-data="{
                        month: new Date().getMonth(),
                        year: new Date().getFullYear(),
                        leaveDates: @js($leaveDates),
                        leaveRemarks: @js($leaveRemarks ?? []),
                        months: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
                        get daysInMonth() { return new Date(this.year, this.month + 1, 0).getDate(); },
                        get firstDay() { return new Date(this.year, this.month, 1).getDay(); },
                        formatDate(d) {
                            return this.year + '-' + String(this.month + 1).padStart(2, '0') + '-' + String(d).padStart(2, '0');
                        },
                        isLeave(d) { return this.leaveDates.includes(this.formatDate(d)); },
                        getRemark(d) { return this.leaveRemarks[this.formatDate(d)] || 'On Leave'; },
                        toggleDate(d) {
                            leaveDate = this.formatDate(d);
                            isRemovingLeave = this.isLeave(d);
                            leaveRemark = isRemovingLeave ? this.getRemark(d) : 'On Leave';
                            leaveModal = true;
                        }
                    }">
                    <h3 class="text-base font-bold text-slate-900 mb-3">My Calendar</h3>

                    <!-- Dropdown Caption Calendar (mode="single", captionLayout="dropdown") -->
                    <div class="rounded-lg border border-slate-200 p-3 mb-3">
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <select x-model.number="month" class="text-xs font-semibold text-slate-700 border border-slate-200 rounded-md px-2 py-1 bg-white">
                                <template x-for="(m, idx) in months" :key="idx">
                                    <option :value="idx" x-text="m"></option>
                                </template>
                            </select>
                            <select x-model.number="year" class="text-xs font-semibold text-slate-700 border border-slate-200 rounded-md px-2 py-1 bg-white">
                                <template x-for="y in [year - 1, year, year + 1, year + 2]" :key="y">
                                    <option :value="y" x-text="y"></option>
                                </template>
                            </select>
                        </div>

                        <div class="grid grid-cols-7 text-center text-[11px] font-medium text-slate-400 mb-1">
                            <span>Su</span><span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span>
                        </div>

                        <div class="grid grid-cols-7 gap-1 text-center text-xs">
                            <template x-for="blank in firstDay" :key="'b' + blank">
                                <span></span>
                            </template>
                            <template x-for="d in daysInMonth" :key="d">
                                <button type="button" @click="toggleDate(d)"
                                    :title="isLeave(d) ? getRemark(d) : ''"
                                    class="h-7 w-7 mx-auto rounded-md flex items-center justify-center transition"
                                    :class="isLeave(d) ? 'bg-rose-600 text-white font-bold' : 'text-slate-700 hover:bg-[#f9eef2] hover:text-[#6b1d3a]'"
                                    x-text="d">
                                </button>
                            </template>
                        </div>
                    </div>

                    <form id="calendar-leave-form" action="{{ route('doctor.calendar.leave') }}" method="POST" class="hidden">
                        @csrf
                        <input type="hidden" name="date">
                    </form>

                    <p class="text-[11px] text-slate-500">Click any date to add/remove leave with remarks.</p>
                    @if (!empty($leaveDates))
                        <div class="mt-2 flex flex-wrap gap-1.5">
                            @foreach ($leaveDates as $ld)
                                <span class="px-2 py-0.5 rounded-md bg-rose-50 border border-rose-200 text-rose-700 text-[11px] font-medium">
                                    {{ \Carbon\Carbon::parse($ld)->format('M d') }}: {{ $leaveRemarks[$ld] ?? 'On Leave' }}
                                </span>
                            @endforeach
                        </div>
                    @endif
                </section>

                <!-- My Services & Availability -->
                <section id="services" class="bg-white dark:bg-[#4A3A40] rounded-xl border border-slate-200 dark:border-[#A83D5A]/40 p-5 shadow-sm">
                    <h3 class="text-base font-bold text-slate-900 mb-1">My Services & Availability</h3>
                    <p class="text-xs text-slate-500 mb-4">Toggle active services offered</p>

                    <div class="space-y-3">
                        @forelse($doctorServices as $ds)
                            <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100 last:border-0 last:pb-0">
                                <div>
                                    <p class="text-sm font-semibold text-slate-800">{{ $ds->service->service_name }}</p>
                                    <p class="text-xs text-slate-500">
                                        {{ $ds->service->duration_minutes }} min • {{ $ds->day_of_week ?? 'Flexible' }}
                                    </p>
                                </div>

                                <form action="{{ route('doctor.services.toggle', $ds) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="w-11 h-6 rounded-full transition relative {{ $ds->availability_status === 'active' ? 'bg-[#6b1d3a]' : 'bg-slate-300' }}">
                                        <span class="absolute top-0.5 w-5 h-5 rounded-full bg-white transition {{ $ds->availability_status === 'active' ? 'right-0.5' : 'left-0.5' }}"></span>
                                    </button>
                                </form>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400">No services assigned yet.</p>
                        @endforelse
                    </div>
                </section>
            </div>
        </div>
    </main>
</div>

<!-- Remarks Modal -->
<div x-show="remarksModal" x-cloak class="fixed inset-0 bg-slate-900/50 flex items-center justify-center p-4 z-50">
    <div @click.away="remarksModal = false" class="bg-white rounded-xl max-w-md w-full p-6 shadow-xl">
        <h3 class="text-lg font-bold text-slate-900 mb-3">Appointment Remarks</h3>
        <form :action="'/doctor/appointments/' + activeAppointment + '/remarks'" method="POST">
            @csrf
            @method('PATCH')
            <textarea name="remarks" x-model="activeRemarks" rows="4" class="w-full rounded-lg border border-slate-300 p-3 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"></textarea>
            <div class="flex justify-end gap-2 mt-4">
                <button type="button" @click="remarksModal = false" class="px-4 py-2 rounded-lg text-sm text-slate-600 hover:bg-slate-100">Cancel</button>
                <button type="submit" class="px-4 py-2 rounded-lg text-sm font-semibold bg-teal-600 text-white hover:bg-teal-700">Save Remarks</button>
            </div>
        </form>
    </div>
</div>

<!-- Set Leave Date Modal -->
<div x-show="leaveModal" x-cloak class="fixed inset-0 bg-slate-900/50 flex items-center justify-center p-4 z-50" style="display: none;">
    <div @click.away="leaveModal = false" class="bg-white dark:bg-[#4A3A40] rounded-xl max-w-sm w-full p-6 shadow-xl border border-[#eadfe3] dark:border-[#A83D5A]/40">
        <h3 class="text-lg font-bold text-slate-900 dark:text-[#A83D5A] mb-1" x-text="isRemovingLeave ? 'Remove Leave Date' : 'Set Leave Remarks'"></h3>
        <p class="text-xs text-slate-500 dark:text-slate-200 mb-4" x-text="'Date: ' + leaveDate"></p>
        <form action="{{ route('doctor.calendar.leave') }}" method="POST" class="space-y-3">
            @csrf
            <input type="hidden" name="date" :value="leaveDate">
            <div x-show="!isRemovingLeave">
                <label class="block text-xs font-semibold text-slate-600 dark:text-[#D98A9B] mb-1">Leave Type / Remarks</label>
                <input type="text" name="remark" x-model="leaveRemark" list="leave-presets" placeholder="e.g. On Leave, Travel, Sick Leave"
                       class="w-full rounded-lg border border-slate-300 p-2.5 text-sm text-slate-900 focus:ring-2 focus:ring-[#6b1d3a] focus:outline-none">
                <datalist id="leave-presets">
                    <option value="On Leave">
                    <option value="Travel">
                    <option value="Sick Leave">
                    <option value="Personal Leave">
                </datalist>
            </div>
            <div class="flex justify-end gap-2 mt-4">
                <button type="button" @click="leaveModal = false" class="px-4 py-2 rounded-lg text-sm text-slate-600 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-[#240A12]">Cancel</button>
                <button type="submit" class="px-4 py-2 rounded-lg text-sm font-semibold bg-[#6b1d3a] text-white hover:bg-[#54152d]"
                        x-text="isRemovingLeave ? 'Remove Leave' : 'Save Leave'"></button>
            </div>
        </form>
    </div>
</div>

@if(session('success'))
    <!-- Bottom-Right Pop-up Alert -->
    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4000)" x-show="show" x-transition
         class="fixed bottom-5 right-5 z-50 max-w-sm rounded-xl border border-emerald-200 dark:border-emerald-700 bg-white dark:bg-[#4A3A40] p-4 shadow-lg flex items-start gap-3">
        <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <div class="flex-1">
            <h4 class="text-sm font-semibold text-slate-900 dark:text-white">{{ session('success') }}</h4>
        </div>
        <button @click="show = false" class="text-xs font-semibold text-slate-400 hover:text-slate-700 dark:hover:text-white">✕</button>
    </div>
@endif

</body>
</html>
