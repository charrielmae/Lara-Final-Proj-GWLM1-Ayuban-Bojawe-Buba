<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Services — A•H•C Medical Clinic</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class' };
        if (localStorage.theme === 'dark') document.documentElement.classList.add('dark');
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-[#F9E7B7] dark:bg-[#240A12] text-stone-800 dark:text-white font-sans antialiased">

<div class="flex min-h-screen">
    <!-- Left Sidebar -->
    <aside class="w-64 sticky top-0 h-screen bg-white dark:bg-[#4A3A40] border-r border-[#eadfe3] dark:border-[#A83D5A]/40 flex flex-col justify-between p-4 shrink-0">
        <div>
            <div class="flex items-center gap-3 px-2 mb-8">
                <div class="w-11 h-9 rounded-lg bg-[#6b1d3a] text-white flex items-center justify-center font-bold text-xs tracking-tight">
                    A•H•C
                </div>
                <div>
                    <h1 class="font-bold text-[#1f1318] dark:text-[#A83D5A] leading-tight">A•H•C Doctor</h1>
                    <p class="text-xs text-[#735c65] dark:text-[#D98A9B]">Medical Clinic Portal</p>
                </div>
            </div>

            <nav class="space-y-1 text-sm font-medium">
                <a href="{{ route('doctor.dashboard') }}" onclick="localStorage.setItem('doctorTab', 'dashboard')"
                   class="w-full text-left flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-[#240A12] transition">
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('doctor.dashboard') }}" onclick="localStorage.setItem('doctorTab', 'appointments')"
                   class="w-full text-left flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-[#240A12] transition">
                    <span>My Appointments</span>
                </a>
                <a href="{{ route('doctor.calendar.index') }}"
                   class="w-full text-left flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-[#240A12] transition">
                    <span>My Calendar</span>
                </a>
                <a href="{{ route('doctor.services.index') }}"
                   class="w-full text-left flex items-center gap-3 px-3 py-2.5 rounded-lg bg-[#6b1d3a] text-white transition">
                    <span>My Services</span>
                </a>
                <a href="{{ route('doctor.profile.index') }}"
                   class="w-full text-left flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-[#240A12] transition">
                    <span>Profile</span>
                </a>
            </nav>
        </div>

        <!-- AvatarDropdown (Logout only) -->
        <div class="pt-4 border-t border-[#eadfe3] dark:border-[#A83D5A]/40 relative" x-data="{ open: false }">
            <button type="button" @click="open = !open"
                    class="w-full flex items-center gap-3 px-2 py-1.5 rounded-xl hover:bg-[#faf8f9] dark:hover:bg-[#240A12] transition text-left">
                <div class="w-9 h-9 rounded-full bg-[#f9eef2] dark:bg-[#240A12] text-[#6b1d3a] dark:text-[#D98A9B] font-bold flex items-center justify-center text-sm shrink-0">
                    {{ substr($doctor->first_name ?? auth()->user()->first_name, 0, 1) }}{{ substr($doctor->last_name ?? auth()->user()->last_name, 0, 1) }}
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-semibold truncate">Dr. {{ $doctor->first_name ?? auth()->user()->first_name }} {{ $doctor->last_name ?? auth()->user()->last_name }}</p>
                    <p class="text-xs text-slate-500 dark:text-slate-300 truncate">{{ $doctor->specialization ?? 'Doctor' }}</p>
                </div>
            </button>

            <div x-show="open" @click.away="open = false" x-transition
                 class="absolute bottom-full left-0 mb-2 w-40 rounded-xl border border-[#eadfe3] dark:border-[#A83D5A]/40 bg-white dark:bg-[#4A3A40] p-1.5 shadow-lg z-50"
                 style="display: none;">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full text-left px-3 py-2 rounded-lg text-xs font-semibold text-red-700 dark:text-red-400 hover:bg-red-50 dark:hover:bg-[#240A12] transition">
                        Log out
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <main class="flex-1 p-6 lg:p-8 overflow-x-hidden flex flex-col justify-between">
        <div>
            <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-[#6b0f2c] dark:text-[#A83D5A]">My Services &amp; Availability</h1>
                    <p class="text-sm text-stone-600 dark:text-slate-300">
                        Manage your schedule, active status, daily slot limits, and shift notes.
                    </p>
                </div>
                <div class="rounded-full bg-white/80 dark:bg-[#4A3A40] px-4 py-1.5 text-xs font-medium text-[#6b0f2c] dark:text-[#D98A9B] shadow-sm border border-[#6b0f2c]/15">
                    Today: {{ now()->format('l, M d, Y') }}
                </div>
            </div>

            <div class="mb-5 flex items-center gap-2.5 rounded-xl border border-[#6b0f2c]/15 bg-white/70 dark:bg-[#4A3A40] px-4 py-3 text-xs text-stone-700 dark:text-slate-200">
                <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#6b0f2c]/10 font-bold text-[#6b0f2c] dark:text-[#D98A9B]">i</span>
                <span>
                    Service names, pricing, turnaround times, and descriptions are managed by the <strong>Clinic Admin</strong>.
                    Contact administration to request catalog updates.
                </span>
            </div>

            @if (session('success'))
                <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-2.5 text-sm text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @php
                $totalCount = $services->count();
                $activeCount = $services->where('is_active', true)->count();
                $todayCount = $services->filter(fn($s) => $s['is_active'] && in_array($todayShort, $s['available_days']))->count();
            @endphp
            <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="rounded-2xl bg-white dark:bg-[#4A3A40] p-4 shadow-sm border border-[#6b0f2c]/10 dark:border-[#A83D5A]/40">
                    <p class="text-xs font-medium uppercase tracking-wide text-stone-500 dark:text-[#D98A9B]">Active Services</p>
                    <p class="mt-1 text-2xl font-bold text-[#6b0f2c] dark:text-white">{{ $activeCount }} <span class="text-sm font-normal text-stone-400">of {{ $totalCount }}</span></p>
                </div>
                <div class="rounded-2xl bg-white dark:bg-[#4A3A40] p-4 shadow-sm border border-[#6b0f2c]/10 dark:border-[#A83D5A]/40">
                    <p class="text-xs font-medium uppercase tracking-wide text-stone-500 dark:text-[#D98A9B]">Available Today ({{ $todayShort }})</p>
                    <p class="mt-1 text-2xl font-bold text-[#6b0f2c] dark:text-white">{{ $todayCount }}</p>
                </div>
                <div class="rounded-2xl bg-white dark:bg-[#4A3A40] p-4 shadow-sm border border-[#6b0f2c]/10 dark:border-[#A83D5A]/40">
                    <p class="text-xs font-medium uppercase tracking-wide text-stone-500 dark:text-[#D98A9B]">Catalog Control</p>
                    <p class="mt-1 text-sm font-semibold text-stone-700 dark:text-slate-200">Admin-Managed Catalog</p>
                </div>
            </div>

            <div class="mb-5 flex flex-wrap items-center gap-3">
                <input type="text" id="serviceSearch" placeholder="Search assigned services..."
                       class="w-full sm:w-64 rounded-xl border border-[#6b0f2c]/20 bg-white dark:bg-[#4A3A40] px-4 py-2 text-sm text-stone-800 dark:text-white focus:border-[#6b0f2c] focus:outline-none" />
                <div class="flex flex-wrap gap-2" id="categoryFilters">
                    <button type="button" data-category="all" class="cat-btn active rounded-full bg-[#6b0f2c] px-3.5 py-1.5 text-xs font-medium text-white">
                        All
                    </button>
                    @foreach ($categories as $cat)
                        <button type="button" data-category="{{ $cat }}" class="cat-btn rounded-full bg-white dark:bg-[#4A3A40] px-3.5 py-1.5 text-xs font-medium text-stone-700 dark:text-slate-200 border border-[#6b0f2c]/15 hover:bg-[#6b0f2c]/5">
                            {{ $cat }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <div class="space-y-3 lg:col-span-6" id="serviceList">
                    @forelse ($services as $index => $service)
                        <div class="service-card cursor-pointer rounded-2xl border bg-white dark:bg-[#4A3A40] p-4 shadow-sm transition hover:border-[#6b0f2c]/50 {{ $index === 0 ? 'border-[#6b0f2c] ring-1 ring-[#6b0f2c]/20' : 'border-[#6b0f2c]/10 dark:border-[#A83D5A]/40' }}"
                             data-id="{{ $service['id'] }}"
                             data-name="{{ strtolower($service['name']) }}"
                             data-category="{{ $service['category'] }}"
                             data-service='@json($service)'>
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <h3 class="font-semibold text-[#6b0f2c] dark:text-[#D98A9B]">{{ $service['name'] }}</h3>
                                    <p class="mt-0.5 text-xs text-stone-500 dark:text-slate-300">
                                        {{ $service['category'] }} • {{ $service['sample_type'] }} • ₱{{ number_format($service['price'], 2) }}
                                    </p>
                                </div>
                                <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $service['is_active'] ? 'bg-emerald-100 text-emerald-700' : 'bg-stone-200 text-stone-600' }}">
                                    {{ $service['is_active'] ? 'Active' : 'Paused' }}
                                </span>
                            </div>

                            <div class="mt-3 flex flex-wrap items-center justify-between gap-2 text-xs text-stone-600">
                                <div class="flex gap-1">
                                    @foreach (['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $day)
                                        <span class="rounded px-1.5 py-0.5 text-[10px] font-semibold {{ in_array($day, $service['available_days']) ? 'bg-[#6b0f2c] text-white' : 'bg-stone-100 dark:bg-[#240A12] text-stone-400' }}">
                                            {{ substr($day, 0, 1) }}
                                        </span>
                                    @endforeach
                                </div>
                                <span class="rounded-full bg-[#F9E7B7] px-2.5 py-0.5 text-[11px] font-medium text-[#6b0f2c]">
                                    {{ $service['preparation'] }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-2xl bg-white dark:bg-[#4A3A40] p-6 text-center text-sm text-stone-500 dark:text-slate-300">
                            No services assigned yet.
                        </div>
                    @endforelse
                </div>

                <div class="lg:col-span-6">
                    @if ($services->isNotEmpty())
                        @php $first = $services->first(); @endphp
                        <form id="editServiceForm" method="POST" action="{{ route('doctor.services.update', $first['id']) }}"
                              class="sticky top-6 rounded-2xl border border-[#6b0f2c]/15 dark:border-[#A83D5A]/40 bg-white dark:bg-[#4A3A40] p-6 shadow-sm">
                            @csrf
                            @method('PUT')

                            <div class="border-b border-stone-100 dark:border-[#A83D5A]/40 pb-4">
                                <p id="panelCategory" class="text-xs font-semibold uppercase tracking-wide text-[#6b0f2c]/70 dark:text-[#D98A9B]">{{ $first['category'] }}</p>
                                <h2 id="panelName" class="mt-0.5 text-xl font-bold text-[#6b0f2c] dark:text-white">{{ $first['name'] }}</h2>
                                <p id="panelDescription" class="mt-1.5 text-xs leading-relaxed text-stone-600 dark:text-slate-200">{{ $first['description'] }}</p>

                                <div class="mt-4 grid grid-cols-2 gap-3 text-xs">
                                    <div class="rounded-lg bg-stone-50 dark:bg-[#240A12] p-2.5">
                                        <span class="text-stone-400">Clinic Price (Read-Only)</span>
                                        <p id="panelPrice" class="mt-0.5 font-semibold text-stone-800 dark:text-white">₱{{ number_format($first['price'], 2) }}</p>
                                    </div>
                                    <div class="rounded-lg bg-stone-50 dark:bg-[#240A12] p-2.5">
                                        <span class="text-stone-400">Turnaround Time</span>
                                        <p id="panelTat" class="mt-0.5 font-semibold text-stone-800 dark:text-white">{{ $first['turnaround_time'] }}</p>
                                    </div>
                                    <div class="rounded-lg bg-stone-50 dark:bg-[#240A12] p-2.5">
                                        <span class="text-stone-400">Sample Type</span>
                                        <p id="panelSample" class="mt-0.5 font-semibold text-stone-800 dark:text-white">{{ $first['sample_type'] }}</p>
                                    </div>
                                    <div class="rounded-lg bg-stone-50 dark:bg-[#240A12] p-2.5">
                                        <span class="text-stone-400">Patient Preparation</span>
                                        <p id="panelPrep" class="mt-0.5 font-semibold text-stone-800 dark:text-white">{{ $first['preparation'] }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-5 space-y-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <label class="text-sm font-semibold text-stone-800 dark:text-white">Service Status</label>
                                        <p class="text-xs text-stone-500 dark:text-slate-300">Pause to temporarily stop accepting patients</p>
                                    </div>
                                    <input type="hidden" name="is_active" value="0">
                                    <label class="relative inline-flex cursor-pointer items-center">
                                        <input type="checkbox" id="panelActive" name="is_active" value="1" class="peer sr-only" {{ $first['is_active'] ? 'checked' : '' }}>
                                        <div class="h-6 w-11 rounded-full bg-stone-300 peer-checked:bg-[#6b0f2c] after:absolute after:left-[2px] after:top-[2px] after:h-5 after:w-5 after:rounded-full after:bg-white after:transition-all peer-checked:after:translate-x-full"></div>
                                    </label>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-stone-800 dark:text-white mb-2">Available Days</label>
                                    <div class="grid grid-cols-4 gap-2 sm:grid-cols-7">
                                        @foreach (['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $day)
                                            <label class="flex cursor-pointer items-center justify-center rounded-lg border border-stone-200 dark:border-[#A83D5A]/40 px-2 py-1.5 text-xs font-medium has-[:checked]:border-[#6b0f2c] has-[:checked]:bg-[#6b0f2c] has-[:checked]:text-white">
                                                <input type="checkbox" name="available_days[]" value="{{ $day }}" class="day-checkbox sr-only" {{ in_array($day, $first['available_days']) ? 'checked' : '' }}>
                                                {{ $day }}
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                                <div>
                                    <label for="panelMaxSlots" class="block text-sm font-semibold text-stone-800 dark:text-white">Max Slots / Day</label>
                                    <input type="number" id="panelMaxSlots" name="max_slots_per_day" min="1" max="200" value="{{ $first['max_slots_per_day'] }}"
                                           class="mt-1 w-32 rounded-lg border border-stone-300 px-3 py-1.5 text-sm text-stone-900 focus:border-[#6b0f2c] focus:outline-none" />
                                </div>

                                <div>
                                    <label for="panelShiftNotes" class="block text-sm font-semibold text-stone-800 dark:text-white">Personal Shift Notes</label>
                                    <textarea id="panelShiftNotes" name="shift_notes" rows="2" placeholder="e.g., Cut-off for fasting samples is 10:00 AM"
                                              class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm text-stone-900 focus:border-[#6b0f2c] focus:outline-none">{{ $first['shift_notes'] }}</textarea>
                                </div>

                                <button type="submit" class="w-full rounded-xl bg-[#6b0f2c] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#520b22]">
                                    Save Availability Changes
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        @include('partials.clinic-vmo')
    </main>
</div>

<script>
    const cards = document.querySelectorAll('.service-card');
    const form = document.getElementById('editServiceForm');
    const searchInput = document.getElementById('serviceSearch');
    const catButtons = document.querySelectorAll('.cat-btn');
    let activeCategory = 'all';

    cards.forEach(card => {
        card.addEventListener('click', () => {
            const data = JSON.parse(card.dataset.service);
            cards.forEach(c => c.classList.remove('border-[#6b0f2c]', 'ring-1', 'ring-[#6b0f2c]/20'));
            card.classList.add('border-[#6b0f2c]', 'ring-1', 'ring-[#6b0f2c]/20');

            form.action = `/doctor/services/${data.id}`;
            document.getElementById('panelCategory').textContent = data.category;
            document.getElementById('panelName').textContent = data.name;
            document.getElementById('panelDescription').textContent = data.description || '';
            document.getElementById('panelPrice').textContent = '₱' + Number(data.price).toLocaleString('en-PH', { minimumFractionDigits: 2 });
            document.getElementById('panelTat').textContent = data.turnaround_time;
            document.getElementById('panelSample').textContent = data.sample_type;
            document.getElementById('panelPrep').textContent = data.preparation;
            document.getElementById('panelActive').checked = data.is_active;
            document.getElementById('panelMaxSlots').value = data.max_slots_per_day;
            document.getElementById('panelShiftNotes').value = data.shift_notes || '';

            document.querySelectorAll('.day-checkbox').forEach(cb => {
                cb.checked = (data.available_days || []).includes(cb.value);
            });
        });
    });

    function filterCards() {
        const query = searchInput.value.toLowerCase();
        cards.forEach(card => {
            const matchesName = card.dataset.name.includes(query);
            const matchesCat = activeCategory === 'all' || card.dataset.category === activeCategory;
            card.style.display = (matchesName && matchesCat) ? '' : 'none';
        });
    }

    searchInput.addEventListener('input', filterCards);
    catButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            activeCategory = btn.dataset.category;
            catButtons.forEach(b => {
                b.classList.remove('bg-[#6b0f2c]', 'text-white');
                b.classList.add('bg-white', 'text-stone-700');
            });
            btn.classList.add('bg-[#6b0f2c]', 'text-white');
            btn.classList.remove('bg-white', 'text-stone-700');
            filterCards();
        });
    });
</script>
</body>
</html>
