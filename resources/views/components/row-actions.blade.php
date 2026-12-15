@props(['edit' => null, 'destroy' => null, 'label' => 'العنصر', 'confirm' => null])

<div {{ $attributes->merge(['class' => 'flex items-center gap-1.5']) }}>
    @if ($edit)
        <a href="{{ $edit }}" class="btn-ghost px-2.5 py-1.5 text-xs" title="تعديل {{ $label }}" aria-label="تعديل {{ $label }}">
            <x-icon name="pencil" class="h-4 w-4" />
        </a>
    @endif

    @if ($destroy)
        <form method="POST" action="{{ $destroy }}" onsubmit="return confirm('{{ $confirm ?? 'حذف '.$label.'؟' }}')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-danger px-2.5 py-1.5 text-xs" title="حذف {{ $label }}" aria-label="حذف {{ $label }}">
                <x-icon name="trash" class="h-4 w-4" />
            </button>
        </form>
    @endif
</div>
