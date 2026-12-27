{{-- Cancel pop-up with a password check. The page's x-data holds cancelUrl and cancelName. --}}
<div x-show="cancelUrl" @keydown.escape.window="cancelUrl = null" style="display: none;"
     role="dialog" aria-modal="true" aria-labelledby="cancel-title"
     class="fixed inset-0 bg-slate-900/50 flex items-center justify-center p-4 z-50">
    <div @click.outside="cancelUrl = null" class="bg-white text-[#1f1318] rounded-xl max-w-sm w-full p-6 shadow-xl">
        <h2 id="cancel-title" class="text-base font-bold">Cancel this appointment?</h2>
        <p class="text-sm text-slate-600 mt-1.5">Enter your password to cancel <span x-text="cancelName"></span>.</p>
        <form method="POST" :action="cancelUrl" class="flex flex-wrap justify-end gap-2 mt-4">
            @csrf
            @method('PATCH')
            <input type="hidden" name="appointment_status" value="cancelled">
            <label class="w-full mb-3 text-xs font-semibold">Your password
                <input type="password" name="password" required autocomplete="current-password" class="w-full mt-1 px-3.5 py-2.5 rounded-xl border border-[#eadfe3] text-sm">
            </label>
            <button type="button" @click="cancelUrl = null" class="px-3.5 py-2 rounded-lg border border-slate-200 text-sm font-semibold">Keep it</button>
            <button class="px-3.5 py-2 rounded-lg bg-red-700 text-white text-sm font-semibold hover:bg-red-800">Confirm cancel</button>
        </form>
    </div>
</div>
