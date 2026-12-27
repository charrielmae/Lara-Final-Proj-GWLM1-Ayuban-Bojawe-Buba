{{-- Pop-up with the queue number, shown once right after check-in --}}
@if (session('checked_in_id') && $checked = \App\Models\Appointment::with(['user', 'patient', 'doctor', 'checkedInBy'])->find(session('checked_in_id')))
    <div x-data="{ open: true }" x-show="open" @keydown.escape.window="open = false"
         role="dialog" aria-modal="true" aria-labelledby="queue-title"
         class="fixed inset-0 bg-slate-900/50 flex items-center justify-center p-4 z-50">
        <div @click.outside="open = false" class="bg-white text-[#1f1318] rounded-xl max-w-sm w-full p-6 shadow-xl text-center">
            <h2 id="queue-title" class="text-sm font-semibold text-[#735c65]">Queue number</h2>
            <p class="text-6xl font-extrabold text-[#6b1d3a] my-2">{{ $checked->queue_number }}</p>
            <p class="font-bold">{{ $checked->patient_name }}</p>
            <p class="text-sm text-[#735c65]">{{ $checked->appointment_code }}</p>
            <p class="text-sm mt-2">{{ $checked->doctor_name }}, {{ $checked->time_label }}</p>
            <p class="text-xs text-[#735c65] mt-2">
                Checked in {{ $checked->checked_in_at->format('g:i A') }} by {{ $checked->checkedInBy?->first_name }} {{ $checked->checkedInBy?->last_name }}
            </p>
            <div class="flex justify-center gap-2 mt-5">
                <button type="button" @click="open = false" class="px-4 py-2 rounded-lg border border-slate-200 text-sm font-semibold">Close</button>
                <a href="{{ route('appointments.slip', $checked) }}" target="_blank" class="px-4 py-2 rounded-lg bg-[#6b1d3a] text-white text-sm font-semibold hover:bg-[#54152d]">Print slip</a>
            </div>
        </div>
    </div>
@endif
