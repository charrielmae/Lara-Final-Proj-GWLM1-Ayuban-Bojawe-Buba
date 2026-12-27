@extends('layouts.app')

@section('title', 'Patients')

@section('content')
<h1 class="mb-5 text-2xl font-extrabold">{{ $__env->yieldContent('title') }}</h1>
@include('partials.member2')
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <form id="filters" method="GET" action="{{ route('patients.index') }}" class="flex flex-wrap gap-2">
        <input type="search" name="search" value="{{ request('search') }}" autocomplete="off"
               placeholder="Search name, code or contact no." class="w-72 rounded-xl border border-[#eadfe3] bg-white dark:text-[#1f1318] px-3.5 py-2 text-sm">
        <select name="sex" class="rounded-xl border border-[#eadfe3] bg-white dark:text-[#1f1318] px-3.5 py-2 text-sm">
            <option value="">Sex: All</option>
            @foreach (['Female', 'Male'] as $option)
                <option value="{{ $option }}" @selected(request('sex') === $option)>{{ $option }}</option>
            @endforeach
        </select>
        <select name="sort" class="rounded-xl border border-[#eadfe3] bg-white dark:text-[#1f1318] px-3.5 py-2 text-sm">
            <option value="newest">Sort: Newest</option>
            <option value="oldest" @selected(request('sort') === 'oldest')>Sort: Oldest</option>
        </select>
        <button class="rounded-xl border border-[#eadfe3] bg-white dark:text-[#1f1318] px-3.5 py-2 text-sm">Search</button>
    </form>
    <a href="{{ route('patients.create') }}" class="rounded-xl bg-[#6b1d3a] hover:bg-[#52142b] px-5 py-2.5 text-sm font-semibold text-white">+ Add Patient</a>
</div>

<div id="results">
    @include('patients._table')
</div>

<div id="delete-modal" class="fixed inset-0 z-10 hidden items-center justify-center bg-black/50 p-4">
    <div class="w-full max-w-sm rounded-3xl border border-[#eadfe3] bg-white dark:text-[#1f1318] p-7 shadow-xl text-center">
        <h2 class="text-lg font-bold">Delete this patient?</h2>
        <p id="delete-message" class="my-3 text-sm"></p>
        <form id="delete-form" method="POST" class="flex justify-center gap-2">
            @csrf
            @method('DELETE')
            <button type="button" id="delete-cancel" class="rounded-xl border border-[#eadfe3] px-4 py-2 text-sm font-semibold">Cancel</button>
            <button class="rounded-xl bg-red-600 px-4 py-2 text-white">Yes, delete</button>
        </form>
    </div>
</div>

<script>
const filters = document.getElementById('filters');
const results = document.getElementById('results');
const modal = document.getElementById('delete-modal');
let timer;
let latest = 0;

// Live search: reload only the table while typing.
async function refresh() {
    const url = filters.action + '?' + new URLSearchParams(new FormData(filters));
    const request = ++latest;
    const response = await fetch(url);
    const page = new DOMParser().parseFromString(await response.text(), 'text/html');
    const table = page.getElementById('results');

    // Ignore old replies, and reload fully if the session has ended.
    if (request !== latest) return;
    if (!table) return window.location.assign(url);

    results.innerHTML = table.innerHTML;
    history.replaceState(null, '', url);
}

filters.addEventListener('input', () => {
    clearTimeout(timer);
    timer = setTimeout(refresh, 300);
});

// Rows per page sits inside the table area, so it needs its own listener.
results.addEventListener('change', (event) => {
    if (event.target.name === 'per_page') refresh();
});

// Delete pop-up. One listener also covers rows added by live search.
results.addEventListener('click', (event) => {
    const button = event.target.closest('[data-delete]');
    if (!button) return;

    const count = Number(button.dataset.count);
    document.getElementById('delete-form').action = button.dataset.delete;
    document.getElementById('delete-message').textContent =
        `You are about to delete ${button.dataset.name}.` +
        (count ? ` Their ${count} appointment(s) will also be removed.` : '') +
        ' This cannot be undone.';
    modal.classList.replace('hidden', 'flex');
});

document.getElementById('delete-cancel').addEventListener('click', () => {
    modal.classList.replace('flex', 'hidden');
});
</script>
@endsection
