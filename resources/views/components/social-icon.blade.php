@props([
    'href',
    'label' => null,
])

@php
    $linkAttributes = $label
        ? $attributes->merge(['aria-label' => $label])
        : $attributes;
@endphp

<a href="{{ $href }}"
   {{ $linkAttributes->merge([
       'class' => 'inline-flex items-center justify-center w-10 h-10 rounded-lg bg-white dark:bg-slate-800/60 border border-gray-200 dark:border-slate-700 text-gray-600 dark:text-slate-400 hover:bg-indigo-50 dark:hover:bg-indigo-500/10 hover:border-indigo-300 dark:hover:border-indigo-500/40 hover:text-indigo-600 dark:hover:text-indigo-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2 dark:focus-visible:ring-offset-gray-900 transition-colors duration-200 [&>svg]:w-5 [&>svg]:h-5',
   ]) }}>
    {{ $icon ?? $slot }}
</a>
