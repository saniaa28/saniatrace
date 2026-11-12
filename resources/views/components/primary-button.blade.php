<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2.5 bg-royal border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-wider hover:bg-royal-700 focus:bg-royal-700 active:bg-royal-800 focus:outline-none focus:ring-2 focus:ring-royal focus:ring-offset-2 transition ease-in-out duration-150 shadow-sm']) }}>
    {{ $slot }}
</button>
