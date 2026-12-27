@extends('layouts.app')

@section('title', "Today's Queue — AHC Medical Clinic")

@section('content')
@php $card = 'bg-white dark:bg-[#4A3A40] border border-[#eadfe3] dark:border-[#A83D5A]/40 rounded-2xl'; @endphp

<div class="max-w-6xl mx-auto space-y-6">
    @include('appointments._header', [
        'title' => "Today's queue",
        'subtitle' => today()->format('l, F j, Y').". {$waiting->count()} waiting, {$expected->count()} not yet arrived, $done completed.",
    ])

    <div class="grid lg:grid-cols-2 gap-6 items-start">
        <section class="{{ $card }}">
            <h2 class="px-5 py-4 font-bold border-b border-[#eadfe3] dark:border-[#A83D5A]/40">Waiting</h2>
            <ul class="divide-y divide-[#eadfe3] dark:divide-[#A83D5A]/40">
                @forelse ($waiting as $appointment)
                    <li class="flex items-center gap-4 px-5 py-4">
                        <span class="text-3xl font-extrabold w-12 text-center text-[#6b1d3a] dark:text-[#D98A9B]">{{ $appointment->queue_number }}</span>
                        <div class="flex-1 min-w-0 text-sm">
                            <a href="{{ route('appointments.show', $appointment) }}" class="font-semibold hover:underline">{{ $appointment->patient_name }}</a>
                            <p class="text-[#735c65] dark:text-[#eadfe3]">{{ $appointment->doctor_name }}, {{ $appointment->time_label }}</p>
                        </div>
                        <form method="POST" action="{{ route('appointments.status', $appointment) }}">
                            @csrf
                            @method('PATCH')
                            <button name="appointment_status" value="completed" class="px-3 py-2 rounded-xl border border-[#6b1d3a] dark:border-[#D98A9B] text-[#6b1d3a] dark:text-[#D98A9B] text-xs font-semibold">Mark completed</button>
                        </form>
                    </li>
                @empty
                    <li class="px-5 py-8 text-center text-sm text-[#735c65] dark:text-[#eadfe3]">Nobody is waiting.</li>
                @endforelse
            </ul>
        </section>

        <section class="{{ $card }}">
            <h2 class="px-5 py-4 font-bold border-b border-[#eadfe3] dark:border-[#A83D5A]/40">Not yet arrived</h2>
            <ul class="divide-y divide-[#eadfe3] dark:divide-[#A83D5A]/40">
                @forelse ($expected as $appointment)
                    <li class="flex items-center gap-4 px-5 py-4">
                        <div class="flex-1 min-w-0 text-sm">
                            <a href="{{ route('appointments.show', $appointment) }}" class="font-semibold hover:underline">{{ $appointment->patient_name }}</a>
                            <p class="text-[#735c65] dark:text-[#eadfe3]">{{ $appointment->doctor_name }}, {{ $appointment->time_label }}</p>
                        </div>
                        <form method="POST" action="{{ route('appointments.checkin', $appointment) }}">
                            @csrf
                            <button class="px-3 py-2 rounded-xl bg-[#6b1d3a] text-white text-xs font-semibold hover:bg-[#54152d]">Check in</button>
                        </form>
                    </li>
                @empty
                    <li class="px-5 py-8 text-center text-sm text-[#735c65] dark:text-[#eadfe3]">No more arrivals expected today.</li>
                @endforelse
            </ul>
        </section>
    </div>

    @include('appointments._checked_in')
</div>
@endsection
