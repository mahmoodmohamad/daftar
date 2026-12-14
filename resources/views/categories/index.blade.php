@extends('layouts.app')

@section('title', 'التصنيفات')

@section('content')
    <x-page-header title="التصنيفات" subtitle="تصنيف واحد بيربط المصروفات والملاحظات والاشتراكات وطلبات البيت.">
        <x-slot:actions>
            <a href="{{ route('categories.create') }}" class="btn-primary">
                <x-icon name="plus" class="h-4 w-4" /> تصنيف جديد
            </a>
        </x-slot:actions>
    </x-page-header>

    @if ($categories->isEmpty())
        <x-empty title="مفيش تصنيفات" hint="التصنيفات بتخليك تعرف فلوسك رايحة فين." icon="tag" />
    @else
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($categories as $category)
                <div class="card">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="h-3 w-3 rounded-full" style="background-color: {{ $category->color }}"></span>
                            <h3 class="text-sm font-semibold text-stone-800">{{ $category->name }}</h3>
                        </div>
                        <div class="flex items-center gap-2 text-xs">
                            <a href="{{ route('categories.edit', $category) }}" class="font-semibold text-brand-700 hover:underline">تعديل</a>
                            <form method="POST" action="{{ route('categories.destroy', $category) }}"
                                  onsubmit="return confirm('حذف التصنيف؟ العناصر المرتبطة بيه هتفضل موجودة من غير تصنيف.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-semibold text-red-600 hover:underline">حذف</button>
                            </form>
                        </div>
                    </div>
                    @if ($category->description)
                        <p class="mt-2 text-xs text-stone-500">{{ $category->description }}</p>
                    @endif
                    <p class="mt-3 text-xs text-stone-500">
                        {{ $category->expenses_count }} مصروف — {{ $category->notes_count }} ملاحظة
                    </p>
                </div>
            @endforeach
        </div>
    @endif
@endsection
