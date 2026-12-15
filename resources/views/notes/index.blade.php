@extends('layouts.app')

@section('title', 'الملاحظات')

@section('content')
    <x-page-header title="الملاحظات" subtitle="أي فكرة قبل ما تطير.">
        <x-slot:actions>
            <a href="{{ route('notes.create') }}" class="btn-primary">
                <x-icon name="plus" class="h-4 w-4" /> ملاحظة جديدة
            </a>
        </x-slot:actions>
    </x-page-header>

    <form method="GET" class="mb-4 grid gap-2 sm:grid-cols-3">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="دوّر في الملاحظات…" class="field-input sm:col-span-2">
        <div class="flex gap-2">
            <select name="category" class="field-input">
                <option value="">كل التصنيفات</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-ghost shrink-0">فلتر</button>
        </div>
    </form>

    @if ($notes->isEmpty())
        <x-empty title="مفيش ملاحظات" hint="اكتب أول حاجة في دماغك، وارجع لها بعدين." icon="note" />
    @else
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($notes as $note)
                <article class="card flex flex-col">
                    <div class="flex items-start justify-between gap-2">
                        <a href="{{ route('notes.edit', $note) }}" class="text-sm font-semibold text-stone-800 hover:text-brand-700">{{ $note->title }}</a>
                        @if ($note->is_pinned)
                            <span class="chip bg-amber-50 text-amber-700">مثبتة</span>
                        @endif
                    </div>
                    <p class="mt-2 line-clamp-4 flex-1 whitespace-pre-line text-xs leading-6 text-stone-600">{{ $note->body }}</p>
                    <div class="mt-3 flex items-center justify-between text-xs text-stone-500">
                        <span>{{ $note->category?->name ?? 'بدون تصنيف' }}</span>
                        <span>{{ $note->updated_at->translatedFormat('j M') }}</span>
                    </div>
                    <div class="mt-3 flex justify-end">
                        <x-row-actions :edit="route('notes.edit', $note)" :destroy="route('notes.destroy', $note)" label="الملاحظة" />
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-4">{{ $notes->links() }}</div>
    @endif
@endsection
