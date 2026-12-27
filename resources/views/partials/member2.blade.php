@if ($errors->any())
    <div role="alert" class="mb-5 rounded-xl border border-red-200 bg-red-50 p-3.5 text-sm text-red-700">{{ $errors->first() }}</div>
@endif

{{-- Confirm pop-up for any form that has data-confirm="message". --}}
<dialog id="confirm-dialog" class="m-auto max-w-sm rounded-3xl border border-[#eadfe3] bg-white p-7 text-center text-[#1f1318] shadow-xl">
    <h2 class="text-lg font-extrabold">Are you sure?</h2>
    <p id="confirm-message" class="my-3 text-sm text-[#735c65]"></p>
    <form method="dialog" class="flex justify-center gap-2">
        <button value="cancel" class="rounded-xl border border-[#eadfe3] px-4 py-2 text-sm font-semibold">Cancel</button>
        <button value="ok" class="rounded-xl bg-red-600 px-4 py-2 text-sm font-semibold text-white">Yes, delete</button>
    </form>
</dialog>
<script>
    (() => {
        const dialog = document.getElementById('confirm-dialog');
        let pending = null;

        document.addEventListener('submit', (event) => {
            if (!event.target.dataset.confirm) return;
            event.preventDefault();
            pending = event.target;
            dialog.returnValue = '';
            document.getElementById('confirm-message').textContent = pending.dataset.confirm;
            dialog.showModal();
        });

        dialog.addEventListener('close', () => {
            if (dialog.returnValue === 'ok') pending.submit();
        });
    })();
</script>
