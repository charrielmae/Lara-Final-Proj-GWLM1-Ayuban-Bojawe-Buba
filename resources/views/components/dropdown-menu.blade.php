@props([
    'label' => 'Options',
    'buttonText' => 'Open',
])

<div class="relative inline-block text-left" x-data="{ open: false }">
    <button type="button" @click="open = !open"
            class="inline-flex items-center justify-between gap-2 px-3 py-1.5 rounded-lg border border-[#eadfe3] dark:border-[#A83D5A]/40 bg-white dark:bg-[#4A3A40] text-xs font-semibold text-[#1f1318] dark:text-white shadow-sm hover:bg-[#faf8f9] dark:hover:bg-[#240A12] transition">
        <span>{{ $buttonText }}</span>
        <svg class="w-3.5 h-3.5 text-[#735c65] dark:text-[#D98A9B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    <div x-show="open" @click.away="open = false" x-transition
         class="absolute right-0 mt-2 w-44 rounded-xl border border-[#eadfe3] dark:border-[#A83D5A]/40 bg-white dark:bg-[#4A3A40] p-1.5 shadow-lg z-50"
         style="display: none;">
        <div class="px-2.5 py-1.5 text-[11px] font-bold uppercase tracking-wider text-[#735c65] dark:text-[#D98A9B]">
            {{ $label }}
        </div>
        <div class="space-y-0.5">
            {{ $slot }}
        </div>
    </div>
</div>
