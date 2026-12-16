@props([
    'label' => null,
    'id' => null,
    'type' => 'text',
])

<div class="space-y-1.5">
    @if($label)
        <label @if($id) for="{{ $id }}" @endif class="block text-sm font-medium text-slate-700">
            {{ $label }}
        </label>
    @endif

    <input
        type="{{ $type }}"
        @if($id) id="{{ $id }}" @endif
        {{ $attributes->merge([
            'class' => 'block w-full rounded-lg border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 disabled:bg-slate-50 disabled:text-slate-500',
        ]) }}
    >
</div>
