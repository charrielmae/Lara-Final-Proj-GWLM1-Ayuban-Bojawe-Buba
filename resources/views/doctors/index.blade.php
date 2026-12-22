@extends('layouts.app')

@section('title', 'Doctors — AHC Medical Clinic')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-[#1f1318] dark:text-[#A83D5A]">Doctors</h1>
        <p class="text-sm text-[#735c65]">Manage clinic doctors stored in MongoDB.</p>
    </div>

    @if (session('success'))
        <div class="p-3.5 rounded-xl bg-green-50 border border-green-200 text-green-800 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if (in_array(auth()->user()->role, ['admin', 'staff']))
    <div class="bg-white dark:bg-[#4A3A40] border border-[#eadfe3] dark:border-[#A83D5A]/40 rounded-2xl p-6">
        <h2 class="text-base font-bold mb-4">Add Doctor</h2>
        <form method="POST" action="{{ route('doctors.store') }}" class="grid md:grid-cols-3 gap-4">
            @csrf
            <input type="text" name="first_name" placeholder="First Name" required
                   class="px-3.5 py-2.5 rounded-xl border border-[#eadfe3] text-sm">
            <input type="text" name="last_name" placeholder="Last Name" required
                   class="px-3.5 py-2.5 rounded-xl border border-[#eadfe3] text-sm">
            <input type="text" name="specialization" placeholder="Specialization" required
                   class="px-3.5 py-2.5 rounded-xl border border-[#eadfe3] text-sm">
            <input type="text" name="phone_num" placeholder="Phone Number"
                   class="px-3.5 py-2.5 rounded-xl border border-[#eadfe3] text-sm">
            <input type="email" name="email" placeholder="Email"
                   class="px-3.5 py-2.5 rounded-xl border border-[#eadfe3] text-sm">
            <div class="md:col-span-3">
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-[#6b1d3a] text-white text-sm font-semibold hover:bg-[#54152d] transition">
                    Add Doctor
                </button>
            </div>
        </form>
    </div>
    @endif

    <div class="grid md:grid-cols-3 gap-4">
        @forelse ($doctors as $doctor)
            <div class="bg-white dark:bg-[#4A3A40] border border-[#eadfe3] dark:border-[#A83D5A]/40 rounded-2xl p-5 flex flex-col justify-between transition-shadow duration-200 hover:shadow-[0_10px_25px_-5px_rgba(0,0,0,0.45)]">
                <div>
                    <h3 class="font-bold text-base text-[#1f1318]">Dr. {{ $doctor->first_name }} {{ $doctor->last_name }}</h3>
                    <p class="text-xs font-semibold text-[#6b1d3a] mt-0.5">{{ $doctor->specialization }}</p>
                    @if ($doctor->email)
                        <p class="text-xs text-[#735c65] mt-2">{{ $doctor->email }}</p>
                    @endif
                </div>
                @if (in_array(auth()->user()->role, ['admin', 'staff']))
                <form method="POST" action="{{ route('doctors.destroy', $doctor->id) }}" class="mt-4 pt-3 border-t border-[#eadfe3]">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs font-semibold text-red-700 hover:underline">Remove</button>
                </form>
                @endif
            </div>
        @empty
            <p class="text-sm text-[#735c65]">No doctors added yet.</p>
        @endforelse
    </div>
</div>
@endsection
