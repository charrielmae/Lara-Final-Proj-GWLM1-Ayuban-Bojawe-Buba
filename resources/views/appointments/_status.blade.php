@php
    $colors = [
        'pending' => 'bg-orange-100 text-orange-900',
        'declined' => 'bg-red-50 text-red-700',
        'completed' => 'bg-green-50 text-green-800',
        'cancelled' => 'bg-red-50 text-red-700',
        'no_show' => 'bg-slate-100 text-slate-700',
        'rescheduled' => 'bg-amber-50 text-amber-800',
        'checked_in' => 'bg-sky-50 text-sky-800',
    ];
@endphp
<span class="inline-block whitespace-nowrap px-2.5 py-1 rounded-full text-xs font-semibold {{ $colors[$appointment->appointment_status] ?? 'bg-[#f9eef2] text-[#6b1d3a]' }}">
    {{ $appointment->status_label }}
</span>
