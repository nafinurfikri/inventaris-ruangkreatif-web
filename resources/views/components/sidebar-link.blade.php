@props(['active' => false])

@php
$classes = $active
    ? 'flex items-center gap-3 px-3 py-2 text-sm font-medium text-blue-600 bg-blue-50 rounded-lg border-l-[3px] border-blue-600'
    : 'flex items-center gap-3 px-3 py-2 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-100 hover:text-gray-900 transition-colors border-l-[3px] border-transparent';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $icon }}
    {{ $slot }}
</a>
