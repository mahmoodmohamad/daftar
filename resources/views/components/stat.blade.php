@props(['label', 'value', 'hint' => null, 'icon' => 'dot', 'tone' => 'brand'])

@php
    $tones = [
        'brand' => 'bg-brand-50 text-brand-700',
        'amber' => 'bg-amber-50 text-amber-700',
        'rose' => 'bg-rose-50 text-rose-700',
        'sky' => 'bg-sky-50 text-sky-700',
    ];
@endphp

<div class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-stone-200/70">
    <div class="flex items-start justify-between gap-2">
        <p class="text-xs font-medium text-stone-500">{{ $label }}</p>
        <span class="rounded-xl p-1.5 {{ $tones[$tone] ?? $tones['brand'] }}">
            <x-icon :name="$icon" class="h-4 w-4" />
        </span>
    </div>
    <p class="mt-2 text-xl font-bold text-stone-900 sm:text-2xl">{{ $value }}</p>
    @if ($hint)
        <p class="mt-1 text-xs text-stone-500">{{ $hint }}</p>
    @endif
</div>
