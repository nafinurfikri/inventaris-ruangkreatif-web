@props(['kondisi'])

@php
$classes = match($kondisi) {
    'Baik' => 'bg-green-100 text-green-700',
    'Rusak Ringan' => 'bg-amber-100 text-amber-700',
    'Rusak Berat' => 'bg-red-100 text-red-700',
    default => 'bg-gray-100 text-gray-700',
};
@endphp

<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $classes }}">
    {{ $kondisi }}
</span>
