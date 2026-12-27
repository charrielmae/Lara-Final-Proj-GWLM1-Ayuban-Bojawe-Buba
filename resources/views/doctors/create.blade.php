@extends('layouts.app')

@section('title', 'Add Doctor')

@section('content')
<h1 class="mb-5 text-2xl font-extrabold">{{ $__env->yieldContent('title') }}</h1>
@include('partials.member2')
<form method="POST" action="{{ route('doctors.store') }}" class="rounded-2xl border border-[#eadfe3] bg-white dark:text-[#1f1318] p-6">
    @include('doctors._form')
</form>
@endsection
