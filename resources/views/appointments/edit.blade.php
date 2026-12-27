@extends('layouts.app')

@section('title', 'Edit appointment — AHC Medical Clinic')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    @include('appointments._header', [
        'title' => 'Edit '.$appointment->appointment_code,
        'subtitle' => 'A new date, time or doctor needs approval again.',
    ])

    @include('appointments._form')
</div>
@endsection
