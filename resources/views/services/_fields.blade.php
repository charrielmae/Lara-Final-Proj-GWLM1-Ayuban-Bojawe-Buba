@csrf
@foreach ([
    'service_name' => ['Service name *', 'text'],
    'description' => ['Description', 'text'],
    'duration_minutes' => ['Duration (minutes) *', 'number'],
    'default_price' => ['Price *', 'number'],
] as $field => [$label, $type])
    <label class="text-xs font-bold">{{ $label }}
        <input type="{{ $type }}" name="{{ $field }}" value="{{ old($field, $service?->$field) }}" @if ($type === 'number') step="{{ $field === 'default_price' ? '0.01' : '1' }}" min="0" @endif class="w-full rounded-xl border border-[#eadfe3] bg-white dark:text-[#1f1318] px-3.5 py-2.5 text-sm focus:border-[#6b1d3a] focus:outline-none">
    </label>
@endforeach
<label class="text-xs font-bold">Status *
    <select name="service_status" class="w-full rounded-xl border border-[#eadfe3] bg-white dark:text-[#1f1318] px-3.5 py-2.5 text-sm focus:border-[#6b1d3a] focus:outline-none">
        @foreach (['active', 'inactive'] as $status)
            <option value="{{ $status }}" @selected(old('service_status', $service?->service_status) === $status)>{{ ucfirst($status) }}</option>
        @endforeach
    </select>
</label>
