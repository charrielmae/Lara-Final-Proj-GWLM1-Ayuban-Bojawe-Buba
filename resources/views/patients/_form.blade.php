@csrf

@if ($errors->any())
    <div class="mb-4 rounded border border-red-300 bg-red-50 p-3 text-red-700">Please fix the fields marked below.</div>
@endif

<div class="grid gap-4 md:grid-cols-2">
    @foreach ([
        'first_name' => ['First name *', 'text'],
        'last_name' => ['Last name *', 'text'],
        'birth_date' => ['Birth date *', 'date'],
        'sex' => ['Sex *', 'select'],
        'contact_number' => ['Contact number *', 'text'],
        'email' => ['Email', 'email'],
        'address' => ['Address *', 'text'],
        'emergency_contact_name' => ['Emergency contact name', 'text'],
        'emergency_contact_number' => ['Emergency contact number', 'text'],
        'medical_notes' => ['Medical notes', 'textarea'],
    ] as $field => [$label, $type])
        @php
            $value = old($field, $field === 'birth_date' ? $patient->birth_date?->format('Y-m-d') : $patient->$field);
        @endphp
        <div @class(['md:col-span-2' => in_array($field, ['address', 'medical_notes'])])>
            <label for="{{ $field }}" class="mb-1 block text-sm font-semibold">{{ $label }}</label>
            @if ($type === 'select')
                <select id="{{ $field }}" name="{{ $field }}" class="w-full rounded-xl border border-[#eadfe3] bg-white dark:text-[#1f1318] px-3.5 py-2 text-sm">
                    <option value="">Choose...</option>
                    @foreach (['Female', 'Male'] as $option)
                        <option value="{{ $option }}" @selected($value === $option)>{{ $option }}</option>
                    @endforeach
                </select>
            @elseif ($type === 'textarea')
                <textarea id="{{ $field }}" name="{{ $field }}" rows="3" class="w-full rounded-xl border border-[#eadfe3] px-3.5 py-2.5 text-sm focus:border-[#6b1d3a] focus:outline-none">{{ $value }}</textarea>
            @else
                <input id="{{ $field }}" type="{{ $type }}" name="{{ $field }}" value="{{ $value }}" class="w-full rounded-xl border border-[#eadfe3] px-3.5 py-2.5 text-sm focus:border-[#6b1d3a] focus:outline-none">
            @endif
            @error($field)
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    @endforeach
</div>

<div class="mt-6 flex justify-end gap-2">
    <a href="{{ route('patients.index') }}" class="rounded-xl border border-[#eadfe3] px-4 py-2 text-sm font-semibold">Cancel</a>
    <button class="rounded-xl bg-[#6b1d3a] hover:bg-[#52142b] px-5 py-2.5 text-sm font-semibold text-white">Save</button>
</div>
