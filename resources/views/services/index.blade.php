@extends('layouts.app')

@section('title', 'Services')

@section('content')
<h1 class="mb-5 text-2xl font-extrabold">{{ $__env->yieldContent('title') }}</h1>
@include('partials.member2')
@if (auth()->user()->role === 'admin')
    <form method="POST" action="{{ route('services.store') }}" class="rounded-2xl border border-[#eadfe3] bg-white dark:text-[#1f1318] mb-5 grid items-end gap-3 p-5 md:grid-cols-3">
        @include('services._fields', ['service' => null])
        <button class="rounded-xl bg-[#6b1d3a] hover:bg-[#52142b] px-5 py-2.5 text-sm font-semibold text-white">+ Add Service</button>
    </form>
@endif

<form method="GET" action="{{ route('services.index') }}" class="mb-4 flex gap-2">
    <input type="search" name="search" value="{{ request('search') }}" placeholder="Search service" class="w-full rounded-xl border border-[#eadfe3] bg-white dark:text-[#1f1318] px-3.5 py-2.5 text-sm focus:border-[#6b1d3a] focus:outline-none !w-72">
    <button class="rounded-xl border border-[#eadfe3] bg-white dark:text-[#1f1318] px-4 py-2 text-sm font-semibold">Search</button>
</form>

<div class="rounded-2xl border border-[#eadfe3] bg-white dark:text-[#1f1318] overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead class="border-b border-[#eadfe3] bg-[#faf6f8] text-xs uppercase text-[#735c65]">
            <tr>
                @foreach (['Service', 'Description', 'Assigned doctor', 'Duration', 'Price', 'Status', 'Actions'] as $heading)
                    <th class="p-3">{{ $heading }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($services as $service)
                <tr class="border-t border-[#eadfe3]">
                    <td class="p-3 font-bold">{{ $service->service_name }}</td>
                    <td class="p-3 text-xs text-[#735c65]">{{ $service->description }}</td>
                    <td class="p-3 text-xs">
                        @forelse ($service->doctorServices->where('scope', '!=', 'removed')->pluck('doctor')->filter()->unique('id') as $doctor)
                            <a href="{{ route('doctors.show', $doctor) }}" class="block whitespace-nowrap font-semibold hover:underline">{{ $doctor->full_name }}</a>
                        @empty
                            <span class="text-[#735c65]">No doctor yet</span>
                        @endforelse
                    </td>
                    <td class="p-3">{{ $service->duration_minutes }} mins</td>
                    <td class="p-3 font-bold text-[#6b1d3a]">&#8369;{{ number_format($service->default_price, 2) }}</td>
                    <td class="p-3">{{ ucfirst($service->service_status) }}</td>
                    <td class="whitespace-nowrap p-3 text-xs font-bold">
                        @if (auth()->user()->role === 'admin')
                            <a href="{{ route('services.edit', $service) }}" class="mr-3 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('services.destroy', $service) }}" class="inline" data-confirm="Delete {{ $service->service_name }}? Its schedules are removed too.">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600 hover:underline">Delete</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="p-6 text-center text-[#735c65]">No services found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $services->links() }}</div>
@endsection
