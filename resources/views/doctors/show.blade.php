@extends('layouts.app')

@section('title', $doctor->full_name)

@section('content')
<h1 class="mb-5 text-2xl font-extrabold">{{ $__env->yieldContent('title') }}</h1>
@include('partials.member2')
<div class="rounded-2xl border border-[#eadfe3] bg-white dark:text-[#1f1318] mb-5 p-5 text-sm">
    <p class="font-bold">{{ $doctor->specialization }} ({{ ucfirst($doctor->doctors_status) }})</p>
    <p class="text-[#735c65]">Fee: &#8369;{{ number_format($doctor->consultation_fee, 2) }} | {{ $doctor->phone_num ?: 'No phone' }} | {{ $doctor->email ?: 'No email' }}</p>
</div>

<h2 class="mb-2 font-extrabold">Services and clinic hours</h2>
<div class="mb-5 grid gap-2 md:grid-cols-2">
    @forelse ($doctor->doctorServices->sortBy(fn ($row) => array_search($row->day_of_week, $days)) as $row)
        <div class="rounded-2xl border border-[#eadfe3] bg-white dark:text-[#1f1318] flex items-center justify-between p-3 text-xs">
            <div>
                <p class="font-bold">{{ $row->service->service_name }}</p>
                <p class="text-[#735c65]">{{ $row->day_of_week }}, {{ \Carbon\Carbon::parse($row->avail_start_time)->format('g:i A') }} - {{ \Carbon\Carbon::parse($row->avail_end_time)->format('g:i A') }}</p>
            </div>
            @if (auth()->user()->role === 'admin')
                <form method="POST" action="{{ route('schedules.destroy', $row) }}" data-confirm="Remove this schedule?">
                    @csrf
                    @method('DELETE')
                    <button class="font-bold text-red-600 hover:underline">Remove</button>
                </form>
            @endif
        </div>
    @empty
        <p class="text-sm text-[#735c65]">No schedule yet.</p>
    @endforelse
</div>

@if (auth()->user()->role === 'admin')
    <form method="POST" action="{{ route('schedules.store', $doctor) }}" class="rounded-2xl border border-[#eadfe3] bg-white dark:text-[#1f1318] space-y-4 p-5">
        @csrf
        <h3 class="font-extrabold">Add or change a schedule</h3>
        <div class="grid gap-3 md:grid-cols-4">
            <label class="text-xs font-bold">Service
                <select name="service_id" class="w-full rounded-xl border border-[#eadfe3] bg-white dark:text-[#1f1318] px-3.5 py-2.5 text-sm focus:border-[#6b1d3a] focus:outline-none">
                    @foreach ($services as $service)
                        <option value="{{ $service->id }}" @selected(old('service_id') == $service->id)>{{ $service->service_name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="text-xs font-bold">Start
                <input type="time" name="avail_start_time" value="{{ old('avail_start_time', '08:00') }}" class="w-full rounded-xl border border-[#eadfe3] bg-white dark:text-[#1f1318] px-3.5 py-2.5 text-sm focus:border-[#6b1d3a] focus:outline-none">
            </label>
            <label class="text-xs font-bold">End
                <input type="time" name="avail_end_time" value="{{ old('avail_end_time', '12:00') }}" class="w-full rounded-xl border border-[#eadfe3] bg-white dark:text-[#1f1318] px-3.5 py-2.5 text-sm focus:border-[#6b1d3a] focus:outline-none">
            </label>
            <label class="text-xs font-bold">Slot (minutes)
                <input type="number" name="slot_interval_time" value="{{ old('slot_interval_time', 30) }}" min="5" class="w-full rounded-xl border border-[#eadfe3] bg-white dark:text-[#1f1318] px-3.5 py-2.5 text-sm focus:border-[#6b1d3a] focus:outline-none">
            </label>
        </div>
        <div class="flex flex-wrap gap-4 text-sm">
            @foreach ($days as $day)
                <label><input type="checkbox" name="days[]" value="{{ $day }}" @checked(in_array($day, old('days', [])))> {{ $day }}</label>
            @endforeach
        </div>
        <button class="rounded-xl bg-[#6b1d3a] hover:bg-[#52142b] px-5 py-2.5 text-sm font-semibold text-white">Save schedule</button>
    </form>
@endif

<a href="{{ route('doctors.index') }}" class="rounded-xl border border-[#eadfe3] bg-white dark:text-[#1f1318] px-4 py-2 text-sm font-semibold mt-4 inline-block">Back</a>
@endsection
