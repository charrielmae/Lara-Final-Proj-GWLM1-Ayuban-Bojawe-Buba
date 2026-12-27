@extends('layouts.app')

@section('title', 'Doctors & Schedules')

@section('content')
<h1 class="mb-5 text-2xl font-extrabold">{{ $__env->yieldContent('title') }}</h1>
@include('partials.member2')
<div class="rounded-2xl border border-[#eadfe3] bg-white dark:text-[#1f1318] mb-4 p-4 text-sm">
    <span class="font-bold">On duty today ({{ now()->format('l') }}):</span>
    {{ $onDuty->pluck('full_name')->join(', ') ?: 'No doctors scheduled' }}
</div>

<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <form method="GET" action="{{ route('doctors.index') }}" class="flex flex-wrap gap-2">
        <input type="search" name="search" value="{{ request('search') }}" placeholder="Search doctor or specialization" class="w-full rounded-xl border border-[#eadfe3] bg-white dark:text-[#1f1318] px-3.5 py-2.5 text-sm focus:border-[#6b1d3a] focus:outline-none !w-72">
        <select name="day" class="w-full rounded-xl border border-[#eadfe3] bg-white dark:text-[#1f1318] px-3.5 py-2.5 text-sm focus:border-[#6b1d3a] focus:outline-none !w-40" onchange="this.form.submit()">
            <option value="">Day: Any</option>
            @foreach ($days as $day)
                <option value="{{ $day }}" @selected(request('day') === $day)>{{ $day }}</option>
            @endforeach
        </select>
        <button class="rounded-xl border border-[#eadfe3] bg-white dark:text-[#1f1318] px-4 py-2 text-sm font-semibold">Search</button>
    </form>
    @if (auth()->user()->role === 'admin')
        <a href="{{ route('doctors.create') }}" class="rounded-xl bg-[#6b1d3a] hover:bg-[#52142b] px-5 py-2.5 text-sm font-semibold text-white">+ Add Doctor</a>
    @endif
</div>

<div class="rounded-2xl border border-[#eadfe3] bg-white dark:text-[#1f1318] overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead class="border-b border-[#eadfe3] bg-[#faf6f8] text-xs uppercase text-[#735c65]">
            <tr>
                @foreach (['Doctor', 'Specialization', 'Available days', 'Hours', 'Fee', 'Status', 'Actions'] as $heading)
                    <th class="p-3">{{ $heading }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($doctors as $doctor)
                @php
                    $rows = $doctor->doctorServices;
                    $start = $rows->min('avail_start_time');
                    $end = $rows->max('avail_end_time');
                @endphp
                <tr class="border-t border-[#eadfe3]">
                    <td class="p-3 font-bold">{{ $doctor->full_name }}</td>
                    <td class="p-3">{{ $doctor->specialization }}</td>
                    <td class="whitespace-nowrap p-3">
                        @foreach ($days as $day)
                            <span @class(['rounded-md px-1.5 py-0.5 text-[11px] font-bold', 'bg-[#6b1d3a] text-white' => $rows->contains('day_of_week', $day), 'bg-[#f9eef2] text-[#735c65]' => ! $rows->contains('day_of_week', $day)])>{{ substr($day, 0, 3) }}</span>
                        @endforeach
                    </td>
                    <td class="whitespace-nowrap p-3">
                        {{ $start ? \Carbon\Carbon::parse($start)->format('g:i A') . ' - ' . \Carbon\Carbon::parse($end)->format('g:i A') : 'Not set' }}
                    </td>
                    <td class="p-3">&#8369;{{ number_format($doctor->consultation_fee, 2) }}</td>
                    <td class="p-3">
                        @if (auth()->user()->role === 'admin')
                            <form method="POST" action="{{ route('doctors.toggle', $doctor) }}">
                                @csrf
                                @method('PATCH')
                                <button title="Click to change" @class(['rounded-full px-3 py-1 text-xs font-bold', 'bg-emerald-100 text-emerald-800' => $doctor->doctors_status === 'active', 'bg-gray-100 text-gray-600' => $doctor->doctors_status !== 'active'])>{{ ucfirst($doctor->doctors_status) }}</button>
                            </form>
                        @else
                            {{ ucfirst($doctor->doctors_status) }}
                        @endif
                    </td>
                    <td class="whitespace-nowrap p-3 text-xs font-bold">
                        <a href="{{ route('doctors.show', $doctor) }}" class="mr-3 text-[#6b1d3a] hover:underline">View</a>
                        @if (auth()->user()->role === 'admin')
                            <a href="{{ route('doctors.edit', $doctor) }}" class="mr-3 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('doctors.destroy', $doctor) }}" class="inline" data-confirm="Delete {{ $doctor->full_name }} and all schedules?">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600 hover:underline">Delete</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="p-6 text-center text-[#735c65]">No doctors found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $doctors->links() }}</div>
@endsection
