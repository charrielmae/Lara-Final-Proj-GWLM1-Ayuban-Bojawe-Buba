@extends('layouts.app')

@section('title', 'Edit ' . $service->service_name)

@section('content')
<h1 class="mb-5 text-2xl font-extrabold">{{ $__env->yieldContent('title') }}</h1>
@include('partials.member2')
<form method="POST" action="{{ route('services.update', $service) }}" class="rounded-2xl border border-[#eadfe3] bg-white dark:text-[#1f1318] grid items-end gap-3 p-6 md:grid-cols-2">
    @method('PUT')
    @include('services._fields')
    <div class="flex gap-2">
        <a href="{{ route('services.index') }}" class="rounded-xl border border-[#eadfe3] bg-white dark:text-[#1f1318] px-4 py-2 text-sm font-semibold">Cancel</a>
        <button class="rounded-xl bg-[#6b1d3a] hover:bg-[#52142b] px-5 py-2.5 text-sm font-semibold text-white">Save</button>
    </div>
</form>
@endsection
