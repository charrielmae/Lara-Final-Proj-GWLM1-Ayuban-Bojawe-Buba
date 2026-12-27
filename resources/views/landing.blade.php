<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>A•H•C Medical Clinic — Sign In</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class' };
        if (localStorage.theme === 'dark') document.documentElement.classList.add('dark');
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-[#F9E7B7] dark:bg-[#240A12] text-[#1f1318] dark:text-white min-h-screen flex flex-col items-center justify-center p-6 antialiased transition-colors" x-data="{ signupModal: false }">
    @php
        $portal = $portal ?? 'customer';
        $titles = [
            'customer' => ['label' => 'Customer / Patient Portal', 'register' => 'Create Patient Account'],
            'doctor'   => ['label' => 'Doctor Portal', 'register' => 'Create Doctor Account'],
            'admin'    => ['label' => 'Admin & Staff Portal', 'register' => 'Create Admin / Staff Account'],
        ];
        $current = $titles[$portal] ?? $titles['customer'];
    @endphp

    <!-- Dark/Light Mode Toggle -->
    <button type="button"
            onclick="document.documentElement.classList.toggle('dark'); localStorage.theme = document.documentElement.classList.contains('dark') ? 'dark' : 'light';"
            class="fixed top-4 right-4 px-3 py-1.5 rounded-lg bg-white dark:bg-slate-800 border border-[#eadfe3] dark:border-slate-700 text-xs font-semibold text-[#1f1318] dark:text-slate-200 shadow-sm">
        🌓 Dark / Light
    </button>

    <!-- Portal Switcher -->
    <div class="mb-6 inline-flex rounded-xl bg-white dark:bg-[#4A3A40] border border-[#eadfe3] dark:border-[#A83D5A]/40 p-1 shadow-sm">
        <a href="{{ route('portal.customer') }}"
           class="px-4 py-2 rounded-lg text-xs font-semibold transition {{ $portal === 'customer' ? 'bg-[#6b1d3a] text-white' : 'text-[#735c65] hover:text-[#1f1318]' }}">
            Customer
        </a>
        <a href="{{ route('portal.doctor') }}"
           class="px-4 py-2 rounded-lg text-xs font-semibold transition {{ $portal === 'doctor' ? 'bg-[#6b1d3a] text-white' : 'text-[#735c65] hover:text-[#1f1318]' }}">
            Doctor
        </a>
        <a href="{{ route('portal.admin') }}"
           class="px-4 py-2 rounded-lg text-xs font-semibold transition {{ $portal === 'admin' ? 'bg-[#6b1d3a] text-white' : 'text-[#735c65] hover:text-[#1f1318]' }}">
            Admin / Staff
        </a>
    </div>

    <!-- Centered Login Card -->
    <div class="w-full max-w-md bg-white dark:bg-[#4A3A40] border border-[#eadfe3] dark:border-[#A83D5A]/40 rounded-2xl p-8 shadow-sm transition-shadow duration-200 hover:shadow-[0_10px_25px_-5px_rgba(0,0,0,0.45)]">
        <div class="relative inline-block" x-data="{ hoverCard: false }" @mouseenter="hoverCard = true" @mouseleave="hoverCard = false">
            <h1 class="text-2xl font-extrabold text-[#6b1d3a] dark:text-[#A83D5A] mb-1 cursor-pointer hover:underline">A•H•C Medical Clinic</h1>

            <!-- HoverCard -->
            <div x-show="hoverCard" x-transition
                 class="absolute left-0 top-full mt-2 w-64 rounded-xl border border-[#eadfe3] dark:border-[#A83D5A]/40 bg-white dark:bg-[#4A3A40] p-4 shadow-lg z-40 flex flex-col gap-1"
                 style="display: none;">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-full bg-[#f9eef2] dark:bg-[#240A12] text-[#6b1d3a] dark:text-[#D98A9B] font-bold text-xs flex items-center justify-center shrink-0">
                        A•H•C
                    </div>
                    <div>
                        <div class="text-sm font-semibold text-[#1f1318] dark:text-white">@ahc_clinic</div>
                        <div class="text-[11px] text-[#735c65] dark:text-[#D98A9B]">{{ $current['label'] }}</div>
                    </div>
                </div>
                <p class="text-xs text-[#735c65] dark:text-slate-200 mt-1">Comprehensive care, queue management, and online appointment booking.</p>
            </div>
        </div>
        <p class="text-sm text-[#735c65] dark:text-[#D98A9B] mb-6">{{ $current['label'] }} — Sign In</p>

        @if ($errors->any())
            <div class="mb-4 p-3 rounded-xl bg-red-50 text-red-700 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" onsubmit="localStorage.setItem('doctorTab', 'dashboard')" class="space-y-4">
            @csrf
            <input type="hidden" name="portal" value="{{ $portal }}">
            <div>
                <label class="block text-xs font-semibold text-[#735c65] mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#eadfe3] text-sm focus:outline-none focus:border-[#6b1d3a]">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#735c65] mb-1">Password</label>
                <input type="password" name="password" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#eadfe3] text-sm focus:outline-none focus:border-[#6b1d3a]">
            </div>
            <button type="submit"
                    class="w-full py-2.5 rounded-xl bg-[#6b1d3a] text-white text-sm font-semibold hover:bg-[#54152d] transition">
                Login
            </button>
        </form>

        <div class="mt-3 text-right">
            <button type="button" @click="signupModal = true"
                    class="text-xs font-semibold text-[#6b1d3a] hover:underline">
                Signup
            </button>
        </div>
    </div>

    <!-- Signup Modal -->
    <div x-show="signupModal" class="fixed inset-0 bg-slate-900/50 flex items-center justify-center p-4 z-50" style="display: none;">
        <div @click.away="signupModal = false" class="bg-white dark:bg-[#4A3A40] border border-[#eadfe3] dark:border-[#A83D5A]/40 rounded-2xl max-w-md w-full p-8 shadow-xl relative transition-shadow duration-200 hover:shadow-[0_10px_25px_-5px_rgba(0,0,0,0.45)]">
            <button type="button" @click="signupModal = false"
                    class="absolute top-4 right-4 text-xs font-semibold text-[#735c65] dark:text-slate-300 hover:text-[#1f1318] dark:hover:text-white">
                ✕
            </button>

            <h2 class="text-xl font-bold text-[#1f1318] dark:text-[#A83D5A] mb-1">{{ $current['register'] }}</h2>
            <p class="text-sm text-[#735c65] dark:text-slate-300 mb-6">Register for {{ $current['label'] }}</p>

            <form method="POST" action="{{ route('register') }}" class="space-y-3">
                @csrf
                <input type="hidden" name="portal" value="{{ $portal }}">

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-[#735c65] mb-1">First Name</label>
                        <input type="text" name="first_name" value="{{ old('first_name') }}" required
                               class="w-full px-3.5 py-2 rounded-xl border border-[#eadfe3] text-sm focus:outline-none focus:border-[#6b1d3a]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#735c65] mb-1">Last Name</label>
                        <input type="text" name="last_name" value="{{ old('last_name') }}" required
                               class="w-full px-3.5 py-2 rounded-xl border border-[#eadfe3] text-sm focus:outline-none focus:border-[#6b1d3a]">
                    </div>
                </div>

                @if ($portal === 'admin')
                    <div>
                        <label class="block text-xs font-semibold text-[#735c65] mb-1">Role</label>
                        <select name="role" required
                                class="w-full px-3.5 py-2 rounded-xl border border-[#eadfe3] text-sm bg-white focus:outline-none focus:border-[#6b1d3a]">
                            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="staff" {{ old('role') === 'staff' ? 'selected' : '' }}>Staff (Frontdesk & Cashier)</option>
                        </select>
                    </div>
                @endif

                @if ($portal === 'doctor')
                    <div>
                        <label class="block text-xs font-semibold text-[#735c65] mb-1">Specialization</label>
                        <input type="text" name="specialization" value="{{ old('specialization') }}" placeholder="e.g. Cardiology" required
                               class="w-full px-3.5 py-2 rounded-xl border border-[#eadfe3] text-sm focus:outline-none focus:border-[#6b1d3a]">
                    </div>
                @endif

                <div>
                    <label class="block text-xs font-semibold text-[#735c65] mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full px-3.5 py-2 rounded-xl border border-[#eadfe3] text-sm focus:outline-none focus:border-[#6b1d3a]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#735c65] mb-1">Password</label>
                    <input type="password" name="password" required
                           class="w-full px-3.5 py-2 rounded-xl border border-[#eadfe3] text-sm focus:outline-none focus:border-[#6b1d3a]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#735c65] mb-1">Confirm Password</label>
                    <input type="password" name="password_confirmation" required
                           class="w-full px-3.5 py-2 rounded-xl border border-[#eadfe3] text-sm focus:outline-none focus:border-[#6b1d3a]">
                </div>
                <button type="submit"
                        class="w-full py-2.5 rounded-xl bg-[#6b1d3a] text-white text-sm font-semibold hover:bg-[#54152d] transition">
                    Create Account
                </button>
            </form>
        </div>
    </div>
</body>
</html>
