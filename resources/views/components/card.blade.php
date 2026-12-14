@props(['title' => null, 'subtitle' => null, 'padding' => 'p-5'])

<section {{ $attributes->merge(['class' => 'rounded-2xl bg-white shadow-sm ring-1 ring-stone-200/70 '.$padding]) }}>
    @if ($title)
        <header class="mb-4 flex items-start justify-between gap-3">
            <div>
                <h2 class="text-base font-semibold text-stone-800">{{ $title }}</h2>
                @if ($subtitle)
                    <p class="mt-0.5 text-xs text-stone-500">{{ $subtitle }}</p>
                @endif
            </div>
            @isset($action)
                <div class="shrink-0">{{ $action }}</div>
            @endisset
        </header>
    @endif

    {{ $slot }}
</section>
