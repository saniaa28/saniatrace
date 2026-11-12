<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-4 py-2.5 bg-white border border-slate-300 rounded-lg font-semibold text-xs text-slate-700 uppercase tracking-wider shadow-xs hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-royal focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
