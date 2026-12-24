@extends('layouts.temp')

@section('title', $patient->full_name)

@section('content')
<dl class="grid gap-4 rounded-2xl border border-[#eadfe3] bg-white p-6 md:grid-cols-2">
    @foreach ([
        'Patient code' => $patient->patient_code,
        'Birth date' => $patient->birth_date->format('M d, Y') . " ({$patient->age} years old)",
        'Sex' => $patient->sex,
        'Contact number' => $patient->contact_number,
        'Email' => $patient->email,
        'Address' => $patient->address,
        'Emergency contact' => trim($patient->emergency_contact_name . ' ' . $patient->emergency_contact_number),
        'Medical notes' => $patient->medical_notes,
    ] as $label => $value)
        <div>
            <dt class="text-xs uppercase text-[#735c65]">{{ $label }}</dt>
            <dd>{{ $value ?: 'None' }}</dd>
        </div>
    @endforeach
</dl>
<div class="mt-4 flex gap-2">
    <a href="{{ route('patients.index') }}" class="rounded-xl border border-[#eadfe3] bg-white px-4 py-2 text-sm font-semibold">Back</a>
    <a href="{{ route('patients.edit', $patient) }}" class="rounded-xl bg-[#6b1d3a] hover:bg-[#52142b] px-5 py-2.5 text-sm font-semibold text-white">Edit</a>
</div>
@endsection
