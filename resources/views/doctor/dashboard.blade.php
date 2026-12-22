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
<body class="bg-[#F9E7B7] dark:bg-[#240A12] text-slate-800 dark:text-white font-sans antialiased transition-colors" x-data="{ remarksModal: false, leaveModal: false, activeAppointment: null, activeRemarks: '' }">

<div class="flex min-h-screen">
    <!-- Left Sidebar -->
    <aside class="w-64 bg-white border-r border-slate-200 flex flex-col justify-between p-4 shrink-0">
        <div>
            <div class="flex items-center gap-3 px-2 mb-8">
                <div class="w-11 h-9 rounded-lg bg-teal-600 text-white flex items-center justify-center font-bold text-xs tracking-tight">
                    A•H•C
                </div>
                <div>
                    <h1 class="font-bold text-slate-900 leading-tight">CareSync Doctor</h1>
                    <p class="text-xs text-slate-500">MedPulse Portal</p>
                </div>
            </div>

            <nav class="space-y-1 text-sm font-medium">
                <a href="{{ route('doctor.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-teal-600 text-white">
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

        <div class="pt-4 border-t border-slate-200 flex items-center gap-3 px-2">
            <div class="w-9 h-9 rounded-full bg-teal-100 text-teal-700 font-bold flex items-center justify-center text-sm">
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
                <h2 class="text-2xl font-bold text-slate-900">Good morning, Dr. {{ $doctor->first_name }} {{ $doctor->last_name }}</h2>
                <p class="text-sm text-slate-500">{{ $doctor->specialization }} Department</p>
            </div>

            <div class="flex items-center gap-3">
                <!-- Live Status Toggle -->
                <form action="{{ route('doctor.status.update') }}" method="POST" class="flex items-center bg-white border border-slate-200 rounded-full px-3 py-1.5 shadow-sm">
                    @csrf
                    @method('PATCH')
                    <span class="w-2.5 h-2.5 rounded-full mr-2 {{ $doctor->doctors_status === 'active' ? 'bg-teal-500' : 'bg-amber-500' }}"></span>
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

        <!-- Flash Message -->
        @if(session('success'))
            <div class="mb-4 px-4 py-2 rounded-lg bg-teal-50 border border-teal-200 text-teal-800 text-sm">
                {{ session('success') }}
            </div>
        @endif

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
                                <button type="submit" class="w-full py-2 rounded-lg bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold transition">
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
                        <p class="text-xs text-teal-600 font-medium mt-4 pt-3 border-t border-slate-100">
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
                                                class="px-3 py-1 rounded-md bg-teal-600 hover:bg-teal-700 text-white text-xs font-medium">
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
                        months: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
                        get daysInMonth() { return new Date(this.year, this.month + 1, 0).getDate(); },
                        get firstDay() { return new Date(this.year, this.month, 1).getDay(); },
                        formatDate(d) {
                            return this.year + '-' + String(this.month + 1).padStart(2, '0') + '-' + String(d).padStart(2, '0');
                        },
                        isLeave(d) { return this.leaveDates.includes(this.formatDate(d)); },
                        toggleDate(d) {
                            const form = document.getElementById('calendar-leave-form');
                            form.querySelector('input[name=date]').value = this.formatDate(d);
                            form.submit();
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
                                    class="h-7 w-7 mx-auto rounded-md flex items-center justify-center transition"
                                    :class="isLeave(d) ? 'bg-rose-600 text-white font-bold' : 'text-slate-700 hover:bg-teal-50 hover:text-teal-700'"
                                    x-text="d">
                                </button>
                            </template>
                        </div>
                    </div>

                    <form id="calendar-leave-form" action="{{ route('doctor.calendar.leave') }}" method="POST" class="hidden">
                        @csrf
                        <input type="hidden" name="date">
                    </form>

                    <p class="text-[11px] text-slate-500">Click any date to toggle leave status.</p>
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
                                        class="w-11 h-6 rounded-full transition relative {{ $ds->availability_status === 'active' ? 'bg-teal-600' : 'bg-slate-300' }}">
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
<div x-show="leaveModal" x-cloak class="fixed inset-0 bg-slate-900/50 flex items-center justify-center p-4 z-50">
    <div @click.away="leaveModal = false" class="bg-white rounded-xl max-w-sm w-full p-6 shadow-xl">
        <h3 class="text-lg font-bold text-slate-900 mb-2">Toggle Leave Date</h3>
        <p class="text-xs text-slate-500 mb-4">Selecting a date already marked on leave will remove it.</p>
        <form action="{{ route('doctor.calendar.leave') }}" method="POST">
            @csrf
            <input type="date" name="date" required class="w-full rounded-lg border border-slate-300 p-2.5 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none">
            <div class="flex justify-end gap-2 mt-4">
                <button type="button" @click="leaveModal = false" class="px-4 py-2 rounded-lg text-sm text-slate-600 hover:bg-slate-100">Cancel</button>
                <button type="submit" class="px-4 py-2 rounded-lg text-sm font-semibold bg-teal-600 text-white hover:bg-teal-700">Update Calendar</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
