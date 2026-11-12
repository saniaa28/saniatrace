<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2.5 bg-coral-red border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-wider hover:bg-red-600 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-coral-red focus:ring-offset-2 transition ease-in-out duration-150 shadow-sm']) }}>
    {{ $slot }}
</button>
