@extends('layouts.app')

@section('title', 'Approvals — AHC Medical Clinic')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    @include('appointments._header', [
        'title' => 'Approvals',
        'subtitle' => "Check each booking before you approve it. The limit is $limit approved appointments per day.",
    ])

    @forelse ($days as $date => $bookings)
        <section class="bg-white dark:bg-[#4A3A40] border border-[#eadfe3] dark:border-[#A83D5A]/40 rounded-2xl">
            <div class="flex flex-wrap items-center justify-between gap-2 px-5 py-4 border-b border-[#eadfe3] dark:border-[#A83D5A]/40">
                <h2 class="font-bold">{{ $bookings[0]->date_label }}</h2>
                <p class="text-sm font-semibold {{ $approved[$date] >= $limit ? 'text-red-700 dark:text-red-300' : '' }}">
                    {{ $approved[$date] }} of {{ $limit }} approved{{ $approved[$date] >= $limit ? ' (full)' : '' }}
                </p>
            </div>
            <ul class="divide-y divide-[#eadfe3] dark:divide-[#A83D5A]/40">
                @foreach ($bookings as $appointment)
                    <li class="flex flex-wrap items-center gap-4 px-5 py-4">
                        <div class="flex-1 min-w-[16rem] text-sm">
                            <a href="{{ route('appointments.show', $appointment) }}" class="font-semibold hover:underline">{{ $appointment->patient_name }}</a>
                            <span class="text-xs text-[#735c65] dark:text-[#eadfe3]">
                                {{ $appointment->appointment_code }}{{ $appointment->isOnlineBooking() ? ', online booking' : '' }}{{ $appointment->approved_at ? ', new schedule' : '' }}
                            </span>
                            <p>{{ $appointment->doctor_name }}, {{ $appointment->time_label }}</p>
                            <p class="text-[#735c65] dark:text-[#eadfe3]">{{ $appointment->reason_for_visit ?? 'No reason given' }}</p>
                        </div>
                        @include('appointments._approve')
                    </li>
                @endforeach
            </ul>
        </section>
    @empty
        <p class="bg-white dark:bg-[#4A3A40] border border-[#eadfe3] dark:border-[#A83D5A]/40 rounded-2xl p-10 text-center text-sm">No bookings are waiting for approval.</p>
    @endforelse
</div>
@endsection
