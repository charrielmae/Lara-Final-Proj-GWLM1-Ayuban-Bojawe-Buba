@extends('layouts.app')

@section('title', 'Edit appointment — AHC Medical Clinic')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    @include('appointments._header', [
        'title' => 'Edit '.$appointment->appointment_code,
        'subtitle' => 'Changing the date or time marks the appointment as rescheduled.',
    ])

    @include('appointments._form')
</div>
@endsection
