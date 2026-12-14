@props(['title', 'hint' => null, 'icon' => 'note'])

<div class="flex flex-col items-center justify-center gap-2 rounded-2xl border border-dashed border-stone-300 bg-stone-50/60 px-6 py-10 text-center">
    <span class="rounded-2xl bg-white p-3 text-stone-400 ring-1 ring-stone-200">
        <x-icon :name="$icon" class="h-6 w-6" />
    </span>
    <p class="text-sm font-semibold text-stone-700">{{ $title }}</p>
    @if ($hint)
        <p class="max-w-sm text-xs text-stone-500">{{ $hint }}</p>
    @endif
</div>
