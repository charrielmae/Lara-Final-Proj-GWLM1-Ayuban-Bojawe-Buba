{{-- Page title, module tabs and error box shared by every page of this module --}}
<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-[#1f1318] dark:text-[#D98A9B]">{{ $title }}</h1>
        <p class="text-sm text-[#735c65] dark:text-[#eadfe3]">{{ $subtitle }}</p>
    </div>

    <nav class="flex flex-wrap gap-2 text-sm font-semibold">
        @php
            $tabs = ['appointments.index' => 'Appointments'];
            if (in_array(auth()->user()->role, ['admin', 'staff'])) {
                $tabs += ['appointments.queue' => "Today's queue", 'reminders.index' => 'Reminders'];
            }
            if (auth()->user()->role === 'admin') {
                $pending = \App\Models\Appointment::where('appointment_status', 'pending')->count();
                $tabs += ['appointments.approvals' => "Approvals ($pending)"];
            }
            $tabs += ['appointments.create' => '+ New appointment'];
        @endphp
        @foreach ($tabs as $route => $label)
            <a href="{{ route($route) }}"
               class="px-4 py-2 rounded-xl border transition {{ request()->routeIs($route)
                    ? 'bg-[#6b1d3a] text-white border-[#6b1d3a]'
                    : 'bg-white dark:bg-[#4A3A40] text-[#6b1d3a] dark:text-white border-[#eadfe3] dark:border-[#A83D5A]/40 hover:bg-[#f9eef2] dark:hover:bg-[#240A12]' }}">
                {{ $label }}
            </a>
        @endforeach
    </nav>
</div>

@if ($errors->any())
    <div role="alert" class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif
