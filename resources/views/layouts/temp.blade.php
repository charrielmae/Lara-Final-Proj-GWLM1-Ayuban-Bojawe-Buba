<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Burgundy Suite</title>
    {{-- Temporary layout. Replace with the group's shared layout. --}}
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="min-h-screen bg-[#faf8f9] text-[#1f1318] antialiased">
    <header class="border-b border-[#eadfe3] bg-white">
        <div class="mx-auto flex max-w-6xl items-center gap-3 px-6 py-4">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#6b1d3a] text-lg font-extrabold text-white">B</div>
            <div>
                <span class="block text-lg font-extrabold leading-none text-[#6b1d3a]">Burgundy Suite</span>
                <span class="text-[11px] font-medium text-[#735c65]">Specialist Clinic &amp; Diagnostics</span>
            </div>
            <nav class="ml-auto flex gap-6 text-sm font-semibold text-[#735c65]">
                @foreach (['patients' => 'Patients', 'doctors' => 'Doctors', 'services' => 'Services'] as $name => $label)
                    <a href="{{ route($name . '.index') }}" @class(['hover:text-[#6b1d3a]', 'text-[#6b1d3a]' => request()->routeIs($name . '.*')])>{{ $label }}</a>
                @endforeach
            </nav>
        </div>
    </header>
    <main class="mx-auto max-w-6xl px-6 py-8">
        <h1 class="mb-5 text-2xl font-extrabold">@yield('title')</h1>

        @if (session('success'))
            <div role="alert" class="mb-5 flex gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-3.5 text-sm text-emerald-800">
                <span aria-hidden="true">&#10004;</span>
                <div>
                    <p class="font-bold">Success</p>
                    <p>{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="mb-5 rounded-xl border border-red-200 bg-red-50 p-3.5 text-sm text-red-700">{{ $errors->first() }}</div>
        @endif

        @yield('content')
    </main>
    {{-- Confirm pop-up for any form that has data-confirm="message". --}}
    <dialog id="confirm-dialog" class="m-auto max-w-sm rounded-3xl border border-[#eadfe3] p-7 text-center shadow-xl backdrop:bg-black/50">
        <h2 class="text-lg font-extrabold">Are you sure?</h2>
        <p id="confirm-message" class="my-3 text-sm text-[#735c65]"></p>
        <form method="dialog" class="flex justify-center gap-2">
            <button value="cancel" class="rounded-xl border border-[#eadfe3] px-4 py-2 text-sm font-semibold">Cancel</button>
            <button value="ok" class="rounded-xl bg-red-600 px-4 py-2 text-sm font-semibold text-white">Yes, delete</button>
        </form>
    </dialog>
    <script>
        const dialog = document.getElementById('confirm-dialog');
        let pending = null;

        document.addEventListener('submit', (event) => {
            if (!event.target.dataset.confirm) return;
            event.preventDefault();
            pending = event.target;
            dialog.returnValue = '';
            document.getElementById('confirm-message').textContent = pending.dataset.confirm;
            dialog.showModal();
        });

        dialog.addEventListener('close', () => {
            if (dialog.returnValue === 'ok') pending.submit();
        });
    </script>
    @stack('scripts')
</body>
</html>
