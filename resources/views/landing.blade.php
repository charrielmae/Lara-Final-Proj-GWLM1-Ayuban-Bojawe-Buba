<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Burgundy Suite Clinic — Sign In</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#faf8f9] text-[#1f1318] min-h-screen flex items-center justify-center p-6 antialiased">
    <div class="w-full max-w-4xl grid md:grid-cols-2 gap-6">
        <!-- Login Card -->
        <div class="bg-white border border-[#eadfe3] rounded-2xl p-8 shadow-sm">
            <h1 class="text-2xl font-extrabold text-[#6b1d3a] mb-1">Burgundy Suite</h1>
            <p class="text-sm text-[#735c65] mb-6">Sign in to your clinic portal</p>

            @if ($errors->any())
                <div class="mb-4 p-3 rounded-xl bg-red-50 text-red-700 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf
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
                    Sign In
                </button>
            </form>
        </div>

        <!-- Register Card -->
        <div class="bg-white border border-[#eadfe3] rounded-2xl p-8 shadow-sm">
            <h2 class="text-xl font-bold text-[#1f1318] mb-1">Create Patient Account</h2>
            <p class="text-sm text-[#735c65] mb-6">Register to book appointments</p>

            <form method="POST" action="{{ route('register') }}" class="space-y-3">
                @csrf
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
                        class="w-full py-2.5 rounded-xl bg-[#f9eef2] text-[#6b1d3a] text-sm font-semibold hover:bg-[#f0dce3] transition">
                    Create Account
                </button>
            </form>
        </div>
    </div>
</body>
</html>
