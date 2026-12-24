@extends('layouts.temp')

@section('title', 'Add Patient')

@section('content')
<form method="POST" action="{{ route('patients.store') }}" class="rounded-2xl border border-[#eadfe3] bg-white p-6">
    @include('patients._form')
</form>
@endsection
