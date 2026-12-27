<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AHC Medical Clinic')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class' };
        if (localStorage.theme === 'dark') document.documentElement.classList.add('dark');
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-[#F9E7B7] dark:bg-[#240A12] text-[#1f1318] dark:text-white flex min-h-screen antialiased transition-colors">

    <!-- Shared Sidebar Navigation (Used Across All Interfaces) -->
    <aside class="w-64 sticky top-0 h-screen bg-white dark:bg-[#4A3A40] border-r border-[#eadfe3] dark:border-[#A83D5A]/40 flex flex-col justify-between p-5 shrink-0 transition-colors">
        <div>
            <!-- Clinic Brand Header -->
            <div class="pb-5 mb-5 border-b border-[#eadfe3] dark:border-[#A83D5A]/40">
                <span class="font-extrabold text-lg text-[#6b1d3a] dark:text-[#A83D5A] block">A•H•C Medical Clinic</span>
                <span class="text-xs text-[#735c65] dark:text-[#D98A9B]">
                    {{ auth()->user()->role === 'admin' ? 'Admin & Staff Portal' : 'Customer & Patient Portal' }}
                </span>
            </div>

            <!-- Only Needed Navigation Links -->
            <nav class="space-y-1.5">
                <a href="{{ route('appointments.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition
                          {{ request()->routeIs('appointments.*') ? 'bg-[#6b1d3a] text-white' : 'text-[#735c65] dark:text-slate-200 hover:bg-[#f9eef2] dark:hover:bg-[#240A12] hover:text-[#1f1318]' }}">
                    {{ auth()->user()->role === 'admin' ? 'Appointments' : 'My Appointments' }}
                </a>

                <a href="{{ route('doctors.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition
                          {{ request()->routeIs('doctors.*') ? 'bg-[#6b1d3a] text-white' : 'text-[#735c65] dark:text-slate-200 hover:bg-[#f9eef2] dark:hover:bg-[#240A12] hover:text-[#1f1318]' }}">
                    Doctors
                </a>

                <a href="{{ route('services.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition
                          {{ request()->routeIs('services.*') ? 'bg-[#6b1d3a] text-white' : 'text-[#735c65] dark:text-slate-200 hover:bg-[#f9eef2] dark:hover:bg-[#240A12] hover:text-[#1f1318]' }}">
                    Services
                </a>

                @if (in_array(auth()->user()->role, ['admin', 'staff']))
                    <a href="{{ route('staff.index') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition
                              {{ request()->routeIs('staff.*') ? 'bg-[#6b1d3a] text-white' : 'text-[#735c65] dark:text-slate-200 hover:bg-[#f9eef2] dark:hover:bg-[#240A12] hover:text-[#1f1318]' }}">
                        Staff Desk
                    </a>
                @endif
            </nav>
        </div>

        <!-- Bottom User Info & Logout Button -->
        <div class="pt-4 border-t border-[#eadfe3] dark:border-[#A83D5A]/40 space-y-3">
            <button type="button"
                    onclick="document.documentElement.classList.toggle('dark'); localStorage.theme = document.documentElement.classList.contains('dark') ? 'dark' : 'light';"
                    class="w-full text-left px-4 py-2 rounded-xl text-xs font-semibold bg-[#faf8f9] dark:bg-[#240A12] text-[#1f1318] dark:text-[#D98A9B] border border-[#eadfe3] dark:border-[#A83D5A]/40 transition">
                🌓 Toggle Dark / Light Mode
            </button>

            <!-- AvatarDropdown (Logout only) -->
            <div class="relative" x-data="{ open: false }">
                <button type="button" @click="open = !open"
                        class="w-full flex items-center gap-3 px-2 py-1.5 rounded-xl hover:bg-[#faf8f9] dark:hover:bg-[#240A12] transition text-left">
                    <div class="w-9 h-9 rounded-full bg-[#6b1d3a] text-white font-bold text-xs flex items-center justify-center shrink-0">
                        {{ strtoupper(substr(auth()->user()->first_name, 0, 1) . substr(auth()->user()->last_name, 0, 1)) }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-bold truncate">{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</p>
                        <p class="text-[11px] text-[#735c65] dark:text-slate-300 truncate">{{ auth()->user()->email }}</p>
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
        </div>
    </aside>

    <!-- Page Content Area -->
    <main class="flex-1 p-8 overflow-y-auto flex flex-col justify-between">
        <div>
            @yield('content')
        </div>
        @include('partials.clinic-vmo')
    </main>

    @if (session('success'))
        <!-- Bottom-Right Alert Component -->
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4000)" x-show="show" x-transition
             class="fixed bottom-5 right-5 z-50 max-w-sm rounded-xl border border-emerald-200 dark:border-emerald-700 bg-white dark:bg-[#4A3A40] p-4 shadow-lg flex items-start gap-3">
            <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div class="flex-1">
                <h4 class="text-sm font-semibold text-slate-900 dark:text-white">Success</h4>
                <p class="text-xs text-slate-600 dark:text-slate-200 mt-0.5">{{ session('success') }}</p>
            </div>
            <button @click="show = false" class="text-xs font-semibold text-slate-400 hover:text-slate-700 dark:hover:text-white">✕</button>
        </div>
    @endif

    <!-- Global Toast Component -->
    <div x-data="{ open: false, title: '', description: '' }"
         @toast.window="title = $event.detail.title; description = $event.detail.description; open = true; setTimeout(() => open = false, 4000)"
         x-show="open" x-transition
         class="fixed bottom-5 right-5 z-50 w-80 rounded-xl border border-slate-200 dark:border-[#A83D5A]/40 bg-white dark:bg-[#4A3A40] p-4 shadow-lg flex items-start justify-between gap-3"
         style="display: none;">
        <div>
            <p class="text-sm font-semibold text-slate-900 dark:text-white" x-text="title"></p>
            <p class="text-xs text-slate-500 dark:text-slate-200 mt-0.5" x-text="description"></p>
        </div>
        <button @click="open = false" class="text-xs font-medium text-slate-600 dark:text-slate-200 hover:text-slate-900 border border-slate-200 dark:border-[#A83D5A]/40 rounded-md px-2 py-1">
            Close
        </button>
    </div>

</body>
</html>
