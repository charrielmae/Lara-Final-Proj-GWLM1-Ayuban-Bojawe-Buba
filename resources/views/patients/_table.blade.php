<div class="overflow-x-auto rounded-2xl border border-[#eadfe3] bg-white dark:text-[#1f1318]">
    <table class="w-full text-left text-sm">
        <thead class="border-b border-[#eadfe3] bg-[#faf6f8] text-xs uppercase text-[#735c65]">
            <tr>
                @foreach (['Patient code', 'Full name', 'Age', 'Sex', 'Contact no.', 'Address', 'Registered', 'Actions'] as $heading)
                    <th class="p-3">{{ $heading }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($patients as $patient)
                <tr class="border-t border-[#eadfe3] hover:bg-[#faf8f9]">
                    <td class="p-3 font-bold text-[#6b1d3a]">{{ $patient->patient_code }}</td>
                    <td class="p-3">{{ $patient->full_name }}</td>
                    <td class="p-3">{{ $patient->age }}</td>
                    <td class="p-3">{{ $patient->sex }}</td>
                    <td class="p-3">{{ $patient->contact_number }}</td>
                    <td class="p-3">{{ $patient->address }}</td>
                    <td class="p-3">{{ $patient->created_at->format('M d, Y') }}</td>
                    <td class="whitespace-nowrap p-3">
                        <a href="{{ route('patients.show', $patient) }}" class="mr-3 text-xs font-bold text-[#6b1d3a] hover:underline">View</a>
                        <a href="{{ route('patients.edit', $patient) }}" class="mr-3 text-xs font-bold text-[#1f1318] hover:underline">Edit</a>
                        @if (auth()->user()->role === 'admin')
                            <button type="button" class="text-xs font-bold text-red-600 hover:underline"
                                    data-delete="{{ route('patients.destroy', $patient) }}"
                                    data-name="{{ $patient->full_name }} ({{ $patient->patient_code }})"
                                    data-count="{{ $patient->appointments_count ?? 0 }}">Delete</button>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="p-6 text-center text-[#735c65]">No patients found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4 flex flex-wrap items-center justify-between gap-4 text-sm">
    <label class="flex items-center gap-2 font-semibold">
        Rows per page
        <select name="per_page" form="filters" class="w-20 rounded-xl border border-[#eadfe3] bg-white dark:text-[#1f1318] px-3 py-2">
            @foreach ([10, 25, 50, 100] as $size)
                <option value="{{ $size }}" @selected($patients->perPage() === $size)>{{ $size }}</option>
            @endforeach
        </select>
    </label>
    <span class="text-[#735c65]">Showing {{ $patients->firstItem() ?? 0 }} to {{ $patients->lastItem() ?? 0 }} of {{ $patients->total() }}</span>
    <nav class="flex gap-2" aria-label="Pagination">
        @foreach (['Previous' => $patients->previousPageUrl(), 'Next' => $patients->nextPageUrl()] as $label => $url)
            @if ($url)
                <a href="{{ $url }}" class="rounded-xl border border-[#eadfe3] bg-white dark:text-[#1f1318] px-4 py-2 font-semibold hover:bg-[#f9eef2]">{{ $label }}</a>
            @else
                <span class="rounded-xl border border-[#eadfe3] px-4 py-2 font-semibold opacity-40">{{ $label }}</span>
            @endif
        @endforeach
    </nav>
</div>
