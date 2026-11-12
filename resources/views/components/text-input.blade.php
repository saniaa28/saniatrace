@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-slate-300 focus:border-royal focus:ring-royal rounded-lg shadow-xs text-sm text-dark-text placeholder-slate-400 transition']) }}>
