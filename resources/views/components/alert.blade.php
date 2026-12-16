@props([
    'type' => 'error',
])

@php
    $styles = [
        'error' => 'border-red-200 bg-red-50 text-red-700',
        'success' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
        'info' => 'border-indigo-200 bg-indigo-50 text-indigo-700',
    ];
    $classes = 'rounded-lg border px-3.5 py-2.5 text-sm '.($styles[$type] ?? $styles['error']);
@endphp

<div {{ $attributes->merge(['class' => $classes]) }} role="alert">
    {{ $slot }}
</div>
