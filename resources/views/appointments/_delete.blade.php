{{-- Delete confirmation. The page's x-data holds deleteUrl and deleteName. --}}
@if (auth()->user()->role === 'admin')
    <div x-show="deleteUrl" @keydown.escape.window="deleteUrl = null" style="display: none;"
         role="dialog" aria-modal="true" aria-labelledby="delete-title"
         class="fixed inset-0 bg-slate-900/50 flex items-center justify-center p-4 z-50">
        <div @click.outside="deleteUrl = null" class="bg-white text-[#1f1318] rounded-xl max-w-sm w-full p-6 shadow-xl">
            <h2 id="delete-title" class="text-base font-bold">Delete this appointment?</h2>
            <p class="text-sm text-slate-600 mt-1.5"><span x-text="deleteName"></span> and its availed services will be removed for good. To keep the record, cancel it instead.</p>
            <form method="POST" :action="deleteUrl" class="flex justify-end gap-2 mt-5">
                @csrf
                @method('DELETE')
                <button type="button" @click="deleteUrl = null" class="px-3.5 py-2 rounded-lg border border-slate-200 text-sm font-semibold">Keep it</button>
                <button class="px-3.5 py-2 rounded-lg bg-red-700 text-white text-sm font-semibold hover:bg-red-800">Delete</button>
            </form>
        </div>
    </div>
@endif
