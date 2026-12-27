{{-- Approve and decline buttons for one pending booking (admin only) --}}
<form method="POST" action="{{ route('appointments.approve', $appointment) }}">
    @csrf
    @method('PATCH')
    <button class="px-4 py-2 rounded-xl bg-[#6b1d3a] text-white text-sm font-semibold hover:bg-[#54152d]">Approve</button>
</form>
<form method="POST" action="{{ route('appointments.decline', $appointment) }}" onsubmit="return confirm('Decline this booking?')">
    @csrf
    @method('PATCH')
    <button class="px-4 py-2 rounded-xl border border-red-700 dark:border-red-300 text-red-700 dark:text-red-300 text-sm font-semibold">Decline</button>
</form>
