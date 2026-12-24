@extends('layouts.temp')

@section('title', 'Edit ' . $doctor->full_name)

@section('content')
<form method="POST" action="{{ route('doctors.update', $doctor) }}" class="rounded-2xl border border-[#eadfe3] bg-white p-6">
    @method('PUT')
    @include('doctors._form')
</form>
@endsection
