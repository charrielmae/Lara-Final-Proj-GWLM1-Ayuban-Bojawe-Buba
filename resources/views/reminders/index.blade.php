@extends('layouts.app')

@section('title', 'Reminders — AHC Medical Clinic')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    @include('appointments._header', [
        'title' => 'Reminders',
        'subtitle' => 'Appointments for tomorrow, '.today()->addDay()->format('l, F j, Y').'. Sending is simulated: no SMS or email goes out.',
    ])

    <div class="bg-white dark:bg-[#4A3A40] border border-[#eadfe3] dark:border-[#A83D5A]/40 rounded-2xl overflow-x-auto">
        <div class="flex items-center justify-between gap-4 px-5 py-4 border-b border-[#eadfe3] dark:border-[#A83D5A]/40">
            <h2 class="font-bold">{{ $appointments->where('reminder_status', 'sent')->count() }} of {{ $appointments->count() }} sent</h2>
            <form method="POST" action="{{ route('reminders.send-all') }}">
                @csrf
                <button @disabled($appointments->where('reminder_status', '!=', 'sent')->isEmpty())
                        class="px-4 py-2 rounded-xl bg-[#6b1d3a] text-white text-sm font-semibold hover:bg-[#54152d] disabled:opacity-40">Send all unsent</button>
            </form>
        </div>
        <table class="w-full text-left text-sm">
            <thead class="bg-[#faf8f9] dark:bg-[#240A12] text-xs uppercase text-[#735c65] dark:text-[#D98A9B]">
                <tr>
                    <th class="px-5 py-3">Patient</th>
                    <th class="px-5 py-3">Contact</th>
                    <th class="px-5 py-3">Doctor and time</th>
                    <th class="px-5 py-3">Reminder</th>
                    <th class="px-5 py-3 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#eadfe3] dark:divide-[#A83D5A]/40">
                @forelse ($appointments as $appointment)
                    @php $sent = $appointment->reminder_status === 'sent'; @endphp
                    <tr>
                        <td class="px-5 py-3">
                            <a href="{{ route('appointments.show', $appointment) }}" class="font-semibold hover:underline">{{ $appointment->patient_name }}</a>
                            <span class="block text-xs text-[#735c65] dark:text-[#eadfe3]">{{ $appointment->appointment_code }}</span>
                        </td>
                        <td class="px-5 py-3 whitespace-nowrap">{{ $appointment->patient->contact_number ?? $appointment->user?->phone_number ?? 'None' }}</td>
                        <td class="px-5 py-3">{{ $appointment->doctor_name }}<span class="block text-xs text-[#735c65] dark:text-[#eadfe3]">{{ $appointment->time_label }}</span></td>
                        <td class="px-5 py-3">{{ $sent ? 'Sent '.$appointment->reminder_sent_at?->format('M j, g:i A') : 'Not sent' }}</td>
                        <td class="px-5 py-3 text-right">
                            <form method="POST" action="{{ route('reminders.send', $appointment) }}">
                                @csrf
                                <button class="px-3 py-1.5 rounded-xl border border-[#6b1d3a] dark:border-[#D98A9B] text-[#6b1d3a] dark:text-[#D98A9B] text-xs font-semibold">{{ $sent ? 'Resend' : 'Send' }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-10 text-center text-[#735c65] dark:text-[#eadfe3]">No appointments tomorrow.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
