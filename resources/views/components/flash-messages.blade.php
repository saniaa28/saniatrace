@if (session('success'))
    <div id="toast-success" class="fixed bottom-6 right-6 z-50 flex items-center gap-3 max-w-md p-4 bg-white border border-emerald-200 rounded-xl shadow-lg transition transform duration-300 ease-out">
        <div class="w-8 h-8 rounded-full bg-emerald-50 text-sage-green flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <div class="text-xs text-slate-700 flex-1">
            <div class="font-bold text-slate-900">Success</div>
            <div>{{ session('success') }}</div>
        </div>
        <button type="button" onclick="document.getElementById('toast-success').remove()" class="text-slate-400 hover:text-slate-600 p-1">
            &times;
        </button>
    </div>
    <script>
        setTimeout(() => {
            const toast = document.getElementById('toast-success');
            if (toast) toast.remove();
        }, 5000);
    </script>
@endif

@if (session('error'))
    <div id="toast-error" class="fixed bottom-6 right-6 z-50 flex items-center gap-3 max-w-md p-4 bg-white border border-red-200 rounded-xl shadow-lg transition transform duration-300 ease-out">
        <div class="w-8 h-8 rounded-full bg-red-50 text-coral-red flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </div>
        <div class="text-xs text-slate-700 flex-1">
            <div class="font-bold text-slate-900">Operational Alert</div>
            <div>{{ session('error') }}</div>
        </div>
        <button type="button" onclick="document.getElementById('toast-error').remove()" class="text-slate-400 hover:text-slate-600 p-1">
            &times;
        </button>
    </div>
    <script>
        setTimeout(() => {
            const toast = document.getElementById('toast-error');
            if (toast) toast.remove();
        }, 6000);
    </script>
@endif
