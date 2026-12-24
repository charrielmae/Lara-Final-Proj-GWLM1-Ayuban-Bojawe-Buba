@extends('layouts.app')

@section('title', 'Services — AHC Medical Clinic')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-[#1f1318] dark:text-[#A83D5A]">Services</h1>
        <p class="text-sm text-[#735c65]">Manage clinic services stored in MongoDB.</p>
    </div>

    @if (session('success'))
        <div class="p-3.5 rounded-xl bg-green-50 border border-green-200 text-green-800 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if (in_array(auth()->user()->role, ['admin', 'staff']))
    <div class="bg-white dark:bg-[#4A3A40] border border-[#eadfe3] dark:border-[#A83D5A]/40 rounded-2xl p-6">
        <h2 class="text-base font-bold mb-4">Add Service</h2>
        <form method="POST" action="{{ route('services.store') }}" class="grid md:grid-cols-2 gap-4">
            @csrf
            <input type="text" name="service_name" placeholder="Service Name" required
                   class="px-3.5 py-2.5 rounded-xl border border-[#eadfe3] text-sm">
            <input type="number" name="duration_minutes" placeholder="Duration (mins)" value="30" required
                   class="px-3.5 py-2.5 rounded-xl border border-[#eadfe3] text-sm">
            <input type="text" name="description" placeholder="Description"
                   class="md:col-span-2 px-3.5 py-2.5 rounded-xl border border-[#eadfe3] text-sm">
            <div class="md:col-span-2">
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-[#6b1d3a] text-white text-sm font-semibold hover:bg-[#54152d] transition">
                    Add Service
                </button>
            </div>
        </form>
    </div>
    @endif

    <div class="grid md:grid-cols-3 gap-4">
        @forelse ($services as $service)
            <div class="bg-white dark:bg-[#4A3A40] border border-[#eadfe3] dark:border-[#A83D5A]/40 rounded-2xl p-5 flex flex-col justify-between transition-shadow duration-200 hover:shadow-[0_10px_25px_-5px_rgba(0,0,0,0.45)]">
                <div>
                    <h3 class="font-bold text-base text-[#1f1318]">{{ $service->service_name }}</h3>
                    <p class="text-sm font-bold text-[#6b1d3a] mt-1">{{ $service->duration_minutes }} mins · {{ ucfirst($service->service_status) }}</p>
                    @if ($service->description)
                        <p class="text-xs text-[#735c65] mt-2">{{ $service->description }}</p>
                    @endif
                </div>
                @if (in_array(auth()->user()->role, ['admin', 'staff']))
                <form method="POST" action="{{ route('services.destroy', $service->id) }}" class="mt-4 pt-3 border-t border-[#eadfe3]">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs font-semibold text-red-700 hover:underline">Remove</button>
                </form>
                @endif
            </div>
        @empty
            <p class="text-sm text-[#735c65]">No services added yet.</p>
        @endforelse
    </div>
</div>
@endsection
