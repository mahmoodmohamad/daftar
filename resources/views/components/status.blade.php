@props(['value', 'map' => [], 'tones' => []])

@php
    $tone = $tones[$value] ?? 'bg-stone-100 text-stone-700';
@endphp

<span class="chip {{ $tone }}">{{ $map[$value] ?? $value }}</span>
