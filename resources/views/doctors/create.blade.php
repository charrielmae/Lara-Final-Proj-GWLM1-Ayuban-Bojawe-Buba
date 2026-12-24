@extends('layouts.temp')

@section('title', 'Add Doctor')

@section('content')
<form method="POST" action="{{ route('doctors.store') }}" class="rounded-2xl border border-[#eadfe3] bg-white p-6">
    @include('doctors._form')
</form>
@endsection
