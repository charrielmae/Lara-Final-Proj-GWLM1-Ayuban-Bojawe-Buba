<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Burgundy Suite Clinic')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#faf8f9] text-[#1f1318] flex min-h-screen antialiased">

    <!-- Shared Sidebar Navigation (Used Across All Interfaces) -->
    <aside class="w-64 bg-white border-r border-[#eadfe3] flex flex-col justify-between p-5 shrink-0">
        <div>
            <!-- Clinic Brand Header -->
            <div class="pb-5 mb-5 border-b border-[#eadfe3]">
                <span class="font-extrabold text-lg text-[#6b1d3a] block">Burgundy Suite</span>
                <span class="text-xs text-[#735c65]">
                    {{ auth()->user()->role === 'admin' ? 'Admin & Staff Portal' : 'Customer & Patient Portal' }}
                </span>
            </div>

            <!-- Only Needed Navigation Links -->
            <nav class="space-y-1.5">
                <a href="{{ route('appointments.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition
                          {{ request()->routeIs('appointments.*') ? 'bg-[#6b1d3a] text-white' : 'text-[#735c65] hover:bg-[#f9eef2] hover:text-[#1f1318]' }}">
                    {{ auth()->user()->role === 'admin' ? 'Appointments' : 'My Appointments' }}
                </a>

                <a href="{{ route('doctors.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition
                          {{ request()->routeIs('doctors.*') ? 'bg-[#6b1d3a] text-white' : 'text-[#735c65] hover:bg-[#f9eef2] hover:text-[#1f1318]' }}">
                    Doctors
                </a>

                <a href="{{ route('services.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition
                          {{ request()->routeIs('services.*') ? 'bg-[#6b1d3a] text-white' : 'text-[#735c65] hover:bg-[#f9eef2] hover:text-[#1f1318]' }}">
                    Services
                </a>

                @if (in_array(auth()->user()->role, ['admin', 'staff']))
                    <a href="{{ route('staff.index') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition
                              {{ request()->routeIs('staff.*') ? 'bg-[#6b1d3a] text-white' : 'text-[#735c65] hover:bg-[#f9eef2] hover:text-[#1f1318]' }}">
                        Staff Desk
                    </a>
                @endif
            </nav>
        </div>

        <!-- Bottom User Info & Logout Button -->
        <div class="pt-4 border-t border-[#eadfe3] space-y-3">
            <div class="px-2">
                <p class="text-xs font-bold truncate">{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</p>
                <p class="text-[11px] text-[#735c65] truncate">{{ auth()->user()->email }}</p>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full text-left px-4 py-2.5 rounded-xl text-sm font-semibold text-red-700 hover:bg-red-50 transition">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Page Content Area (Injected by Each Member's View) -->
    <main class="flex-1 p-8 overflow-y-auto">
        @yield('content')
    </main>

</body>
</html>
