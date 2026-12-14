@if ($paginator->hasPages())
    <nav role="navigation" aria-label="ترقيم الصفحات" class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-xs text-stone-500">
            بنعرض {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} من {{ $paginator->total() }}
        </p>

        <div class="flex items-center gap-1">
            @if ($paginator->onFirstPage())
                <span class="rounded-lg px-2.5 py-1.5 text-xs text-stone-300">السابق</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-stone-600 ring-1 ring-stone-300 hover:bg-white">السابق</a>
            @endif

            @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
                @if ($page == $paginator->currentPage())
                    <span class="rounded-lg bg-brand-700 px-3 py-1.5 text-xs font-bold text-white">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold text-stone-600 ring-1 ring-stone-300 hover:bg-white">{{ $page }}</a>
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-stone-600 ring-1 ring-stone-300 hover:bg-white">التالي</a>
            @else
                <span class="rounded-lg px-2.5 py-1.5 text-xs text-stone-300">التالي</span>
            @endif
        </div>
    </nav>
@endif
