@extends('layouts.app')

@section('title', 'Edit ' . $doctor->full_name)

@section('content')
<h1 class="mb-5 text-2xl font-extrabold">{{ $__env->yieldContent('title') }}</h1>
@include('partials.member2')
<form method="POST" action="{{ route('doctors.update', $doctor) }}" class="rounded-2xl border border-[#eadfe3] bg-white dark:text-[#1f1318] p-6">
    @method('PUT')
    @include('doctors._form')
</form>
@endsection
