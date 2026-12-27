@extends('layouts.app')

@section('title', 'New appointment — AHC Medical Clinic')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    @include('appointments._header', [
        'title' => 'New appointment',
        'subtitle' => 'Choose the doctor, services and time. The slot is checked before you save.',
    ])

    @include('appointments._form')
</div>
@endsection
