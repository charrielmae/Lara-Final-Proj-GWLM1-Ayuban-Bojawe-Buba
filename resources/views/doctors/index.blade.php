@extends('layouts.app')

@section('title', 'Doctors — AHC Medical Clinic')

@section('content')
<div class="max-w-5xl mx-auto space-y-6" x-data="{ doctorModal: false, selectedDoctor: { id: '', name: '', specialization: '', email: '', avatar: '', services: [] } }">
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
            @php
                $fullName = 'Dr. ' . $doctor->first_name . ' ' . $doctor->last_name;
                $servicesList = $doctor->doctorServices->map(fn($ds) => $ds->service?->service_name)->filter()->values()->all();
                $avatarUrl = $doctor->profile_image
                    ? asset($doctor->profile_image)
                    : 'https://ui-avatars.com/api/?name=' . urlencode($doctor->first_name . ' ' . $doctor->last_name) . '&background=6b1d3a&color=fff&size=128';
            @endphp
            <div @click="doctorModal = true; selectedDoctor = { id: @js($doctor->id), name: @js($fullName), specialization: @js($doctor->specialization), email: @js($doctor->email ?? 'No email provided'), avatar: @js($avatarUrl), services: @js($servicesList) }"
                 class="cursor-pointer bg-white dark:bg-[#4A3A40] border border-[#eadfe3] dark:border-[#A83D5A]/40 rounded-2xl p-5 flex flex-col justify-between transition-shadow duration-200 hover:shadow-[0_10px_25px_-5px_rgba(0,0,0,0.45)]">
                <div>
                    <h3 class="font-bold text-base text-[#1f1318] dark:text-white">{{ $fullName }}</h3>
                    <p class="text-xs font-semibold text-[#6b1d3a] dark:text-[#D98A9B] mt-0.5">{{ $doctor->specialization }}</p>
                    @if ($doctor->email)
                        <p class="text-xs text-[#735c65] dark:text-slate-300 mt-2">{{ $doctor->email }}</p>
                    @endif
                </div>
                @if (in_array(auth()->user()->role, ['admin', 'staff']))
                <form @click.stop method="POST" action="{{ route('doctors.destroy', $doctor->id) }}" class="mt-4 pt-3 border-t border-[#eadfe3] dark:border-[#A83D5A]/40">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs font-semibold text-red-700 dark:text-red-400 hover:underline">Remove</button>
                </form>
                @endif
            </div>
        @empty
            <p class="text-sm text-[#735c65]">No doctors added yet.</p>
        @endforelse
    </div>

    <!-- Doctor Details Modal -->
    <div x-show="doctorModal" class="fixed inset-0 bg-slate-900/50 flex items-center justify-center p-4 z-50" style="display: none;">
        <div @click.away="doctorModal = false" class="bg-white dark:bg-[#4A3A40] border border-[#eadfe3] dark:border-[#A83D5A]/40 rounded-2xl max-w-md w-full p-6 shadow-xl relative">
            <button type="button" @click="doctorModal = false"
                    class="absolute top-4 right-4 text-xs font-semibold text-[#735c65] dark:text-slate-300 hover:text-[#1f1318] dark:hover:text-white">
                ✕
            </button>

            <div class="flex flex-col items-center text-center">
                <img :src="selectedDoctor.avatar" :alt="selectedDoctor.name"
                     class="w-24 h-24 rounded-full object-cover border-4 border-[#f9eef2] dark:border-[#A83D5A] shadow-sm mb-3">
                <h3 class="text-lg font-extrabold text-[#1f1318] dark:text-white" x-text="selectedDoctor.name"></h3>
                <p class="text-xs font-semibold text-[#6b1d3a] dark:text-[#D98A9B]" x-text="selectedDoctor.specialization"></p>
                <p class="text-xs text-[#735c65] dark:text-slate-200 mt-1" x-text="selectedDoctor.email"></p>
            </div>

            <div class="mt-5 pt-4 border-t border-[#eadfe3] dark:border-[#A83D5A]/40">
                <h4 class="text-xs font-bold uppercase tracking-wider text-[#735c65] dark:text-[#D98A9B] mb-2">Services Offered</h4>
                <div class="flex flex-wrap gap-2">
                    <template x-for="svc in selectedDoctor.services" :key="svc">
                        <span class="px-3 py-1 rounded-full bg-[#f9eef2] dark:bg-[#240A12] text-[#6b1d3a] dark:text-[#D98A9B] text-xs font-semibold" x-text="svc"></span>
                    </template>
                    <p x-show="selectedDoctor.services.length === 0" class="text-xs text-[#735c65] dark:text-slate-300">
                        No services assigned yet.
                    </p>
                </div>
            </div>

            <template x-if="@js(in_array(auth()->user()->role, ['admin', 'staff'])) || selectedDoctor.email === @js(auth()->user()->email)">
                <form :action="'/doctors/' + selectedDoctor.id + '/photo'" method="POST" enctype="multipart/form-data"
                      class="mt-5 pt-4 border-t border-[#eadfe3] dark:border-[#A83D5A]/40 space-y-2">
                    @csrf
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#735c65] dark:text-[#D98A9B]">Upload Profile Photo</label>
                    <div class="flex items-center gap-2">
                        <input type="file" name="profile_image" accept="image/*" required
                               class="text-xs text-[#735c65] dark:text-slate-200 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#f9eef2] file:text-[#6b1d3a]">
                        <button type="submit"
                                class="px-3 py-1.5 rounded-lg bg-[#6b1d3a] text-white text-xs font-semibold hover:bg-[#54152d] shrink-0">
                            Upload
                        </button>
                    </div>
                </form>
            </template>
        </div>
    </div>
</div>
@endsection
