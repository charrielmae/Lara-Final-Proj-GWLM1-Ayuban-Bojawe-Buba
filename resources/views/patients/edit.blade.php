@extends('layouts.temp')

@section('title', 'Edit Patient ' . $patient->patient_code)

@section('content')
<form method="POST" action="{{ route('patients.update', $patient) }}" class="rounded-2xl border border-[#eadfe3] bg-white p-6">
    @method('PUT')
    @include('patients._form')
</form>
@endsection
