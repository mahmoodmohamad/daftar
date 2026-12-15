@extends('layouts.app')

@section('title', 'الكتب')

@section('content')
    <x-page-header title="الكتب" subtitle="اللي عايز تقراه، واللي بتقراه، واللي خلصته.">
        <x-slot:actions>
            <a href="{{ route('books.create') }}" class="btn-primary">
                <x-icon name="plus" class="h-4 w-4" /> كتاب جديد
            </a>
        </x-slot:actions>
    </x-page-header>

    <div class="mb-4 flex flex-wrap items-center gap-2">
        <a href="{{ route('books.index') }}" @class(['chip', 'bg-brand-700 text-white' => ! request('status'), 'bg-white text-stone-600 ring-1 ring-stone-200' => (bool) request('status')])>الكل</a>
        @foreach (\App\Models\Book::STATUSES as $key => $label)
            <a href="{{ route('books.index', ['status' => $key]) }}"
               @class(['chip', 'bg-brand-700 text-white' => request('status') === $key, 'bg-white text-stone-600 ring-1 ring-stone-200' => request('status') !== $key])>
                {{ $label }} ({{ $counts[$key] ?? 0 }})
            </a>
        @endforeach
    </div>

    @if ($books->isEmpty())
        <x-empty title="مفيش كتب هنا" hint="ضيف أول كتاب في قائمة اللي عايز تقراه." icon="book" />
    @else
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($books as $book)
                <div class="card">
                    <div class="flex items-start justify-between gap-2">
                        <a href="{{ route('books.edit', $book) }}" class="text-sm font-semibold text-stone-800 hover:text-brand-700">{{ $book->title }}</a>
                        <x-status :value="$book->status" :map="\App\Models\Book::STATUSES" :tones="['reading' => 'bg-brand-50 text-brand-700', 'finished' => 'bg-emerald-50 text-emerald-700', 'want' => 'bg-stone-100 text-stone-600', 'paused' => 'bg-amber-50 text-amber-700']" />
                    </div>
                    <p class="mt-1 text-xs text-stone-500">{{ $book->author ?: 'بدون مؤلف' }}</p>

                    @if ($book->progress() !== null)
                        <div class="mt-3">
                            <div class="h-1.5 w-full overflow-hidden rounded-full bg-stone-100">
                                <div class="h-full rounded-full bg-brand-600" style="width: {{ $book->progress() }}%"></div>
                            </div>
                            <p class="mt-1 text-xs text-stone-500">{{ $book->current_page }} من {{ $book->total_pages }} صفحة — {{ $book->progress() }}%</p>
                        </div>
                    @endif

                    @if ($book->rating)
                        <p class="mt-2 text-xs text-amber-600">{{ str_repeat('★', (int) $book->rating) }}</p>
                    @endif

                    <div class="mt-3 flex justify-end">
                        <x-row-actions :edit="route('books.edit', $book)" :destroy="route('books.destroy', $book)" label="الكتاب" />
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">{{ $books->links() }}</div>
    @endif
@endsection
