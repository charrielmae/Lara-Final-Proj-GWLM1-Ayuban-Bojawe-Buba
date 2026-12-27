@csrf

<div class="grid gap-4 md:grid-cols-2">
    @foreach ([
        'first_name' => ['First name *', 'text'],
        'last_name' => ['Last name *', 'text'],
        'specialization' => ['Specialization *', 'text'],
        'consultation_fee' => ['Consultation fee *', 'number'],
        'phone_num' => ['Phone number', 'text'],
        'email' => ['Email', 'email'],
    ] as $field => [$label, $type])
        <div>
            <label for="{{ $field }}" class="mb-1 block text-xs font-bold">{{ $label }}</label>
            <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" value="{{ old($field, $doctor->$field) }}" @if ($type === 'number') step="0.01" min="0" @endif class="w-full rounded-xl border border-[#eadfe3] bg-white dark:text-[#1f1318] px-3.5 py-2.5 text-sm focus:border-[#6b1d3a] focus:outline-none">
            @error($field) <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
    @endforeach
    <div>
        <label for="doctors_status" class="mb-1 block text-xs font-bold">Status *</label>
        <select id="doctors_status" name="doctors_status" class="w-full rounded-xl border border-[#eadfe3] bg-white dark:text-[#1f1318] px-3.5 py-2.5 text-sm focus:border-[#6b1d3a] focus:outline-none">
            @foreach (['active', 'inactive', 'on_break', 'on_leave'] as $status)
                <option value="{{ $status }}" @selected(old('doctors_status', $doctor->doctors_status) === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
        @error('doctors_status') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mt-6 flex justify-end gap-2">
    <a href="{{ route('doctors.index') }}" class="rounded-xl border border-[#eadfe3] bg-white dark:text-[#1f1318] px-4 py-2 text-sm font-semibold">Cancel</a>
    <button class="rounded-xl bg-[#6b1d3a] hover:bg-[#52142b] px-5 py-2.5 text-sm font-semibold text-white">Save</button>
</div>
