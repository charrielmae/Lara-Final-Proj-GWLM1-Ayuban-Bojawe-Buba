@extends('layouts.app')

@section('title', $doctor->full_name)

@section('content')
<h1 class="mb-5 text-2xl font-extrabold">{{ $__env->yieldContent('title') }}</h1>
@include('partials.member2')
<div class="rounded-2xl border border-[#eadfe3] bg-white dark:text-[#1f1318] mb-5 p-5 text-sm">
    <p class="font-bold">{{ $doctor->specialization }} ({{ ucfirst($doctor->doctors_status) }})</p>
    <p class="text-[#735c65]">Fee: &#8369;{{ number_format($doctor->consultation_fee, 2) }} | {{ $doctor->phone_num ?: 'No phone' }} | {{ $doctor->email ?: 'No email' }}</p>
</div>

<h2 class="font-extrabold">Services and duty days</h2>
<p class="mb-3 text-sm text-[#735c65]">Clinic hours: Monday to Friday 8:00 AM - 5:00 PM (lunch 12:00 - 1:00), Saturday 8:00 AM - 12:00 PM.</p>

@php
    $isAdmin = auth()->user()->role === 'admin';
    $cards = $doctor->doctorServices
        ->filter(fn ($row) => $row->service && $row->scope !== 'removed')
        ->groupBy('service_id')
        ->sortBy(fn ($rows) => $rows->first()->service->service_name);
@endphp

<div class="mb-5 space-y-3">
    @forelse ($cards as $serviceId => $rows)
        @php
            // A row without a weekday means every day.
            $ticked = $rows->contains(fn ($row) => ! $row->day_of_week) ? $days : $rows->pluck('day_of_week')->all();
            $name = $rows->first()->service->service_name;
        @endphp
        <div class="rounded-2xl border border-[#eadfe3] bg-white dark:text-[#1f1318] p-4">
            <div class="mb-3 flex items-center justify-between gap-3">
                <p class="font-bold">{{ $name }}</p>
                @if ($isAdmin)
                    <form method="POST" action="{{ route('schedules.store', $doctor) }}" data-confirm="Remove {{ $name }} from {{ $doctor->full_name }}?">
                        @csrf
                        <input type="hidden" name="service_id" value="{{ $serviceId }}">
                        <input type="hidden" name="remove" value="1">
                        <button class="text-xs font-bold text-red-600 hover:underline">Remove</button>
                    </form>
                @endif
            </div>
            <form method="POST" action="{{ route('schedules.store', $doctor) }}" class="flex flex-wrap items-center gap-2">
                @csrf
                <input type="hidden" name="service_id" value="{{ $serviceId }}">
                @foreach ($days as $day)
                    <label class="cursor-pointer">
                        <input type="checkbox" name="days[]" value="{{ $day }}" class="peer sr-only" @checked(in_array($day, $ticked)) @disabled(! $isAdmin)>
                        <span class="block w-14 rounded-xl border border-[#eadfe3] py-2 text-center text-sm font-semibold text-[#735c65] peer-checked:border-[#6b1d3a] peer-checked:bg-[#6b1d3a] peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-[#6b1d3a] peer-focus-visible:ring-offset-2">{{ substr($day, 0, 3) }}</span>
                    </label>
                @endforeach
                @if ($isAdmin)
                    <button class="ml-auto rounded-xl border border-[#6b1d3a] px-4 py-2 text-sm font-semibold text-[#6b1d3a]">Save days</button>
                @endif
            </form>
        </div>
    @empty
        <p class="text-sm text-[#735c65]">No services yet.</p>
    @endforelse
</div>

@if ($isAdmin)
    @php $others = $services->reject(fn ($service) => $cards->has((string) $service->id)); @endphp
    @if ($others->isNotEmpty())
        <form method="POST" action="{{ route('schedules.store', $doctor) }}" class="rounded-2xl border border-[#eadfe3] bg-white dark:text-[#1f1318] flex flex-wrap items-end gap-3 p-4">
            @csrf
            @foreach ($days as $day)
                <input type="hidden" name="days[]" value="{{ $day }}">
            @endforeach
            <label class="text-xs font-bold">Add a service
                <select name="service_id" required class="block w-72 max-w-full rounded-xl border border-[#eadfe3] bg-white dark:text-[#1f1318] px-3.5 py-2.5 text-sm focus:border-[#6b1d3a] focus:outline-none">
                    <option value="">Choose a service</option>
                    @foreach ($others as $service)
                        <option value="{{ $service->id }}">{{ $service->service_name }}</option>
                    @endforeach
                </select>
            </label>
            <button class="rounded-xl bg-[#6b1d3a] hover:bg-[#52142b] px-5 py-2.5 text-sm font-semibold text-white">Add</button>
            <p class="w-full text-xs text-[#735c65]">It starts as Monday to Saturday. Untick the days you do not need, then save.</p>
        </form>
    @endif
@endif

<a href="{{ route('doctors.index') }}" class="rounded-xl border border-[#eadfe3] bg-white dark:text-[#1f1318] px-4 py-2 text-sm font-semibold mt-4 inline-block">Back</a>
@endsection
