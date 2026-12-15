@extends('layouts.app')

@section('title', 'التذكيرات')

@section('content')
    <x-page-header title="التذكيرات" :subtitle="$pending->count().' تذكير لسه مفتوح'">
        <x-slot:actions>
            <a href="{{ route('reminders.create') }}" class="btn-primary">
                <x-icon name="plus" class="h-4 w-4" /> تذكير جديد
            </a>
        </x-slot:actions>
    </x-page-header>

    @if ($pending->isEmpty())
        <x-empty title="مفيش تذكيرات مفتوحة" hint="سجّل أي حاجة متعرفش تنسى ميعادها." icon="bell" />
    @else
        <div class="space-y-2">
            @foreach ($pending as $reminder)
                <div @class(['card flex items-center gap-3 py-3', 'ring-red-200' => $reminder->isOverdue()])>
                    <span @class(['h-2.5 w-2.5 shrink-0 rounded-full', 'bg-red-500' => $reminder->isOverdue(), 'bg-brand-500' => ! $reminder->isOverdue()])></span>

                    <div class="min-w-0 flex-1">
                        <a href="{{ route('reminders.edit', $reminder) }}" class="block truncate text-sm font-semibold text-stone-800 hover:text-brand-700">
                            {{ $reminder->title }}
                        </a>
                        <p class="text-xs text-stone-500">
                            {{ $reminder->remind_at->translatedFormat('l، j M Y — g:i A') }}
                            @if ($reminder->category) · {{ $reminder->category->name }} @endif
                            @if ($reminder->isOverdue()) · <span class="font-semibold text-red-600">فات ميعاده</span> @endif
                        </p>
                    </div>

                    <span class="chip bg-stone-100 text-stone-600">{{ \App\Models\Reminder::PRIORITIES[$reminder->priority] ?? $reminder->priority }}</span>

                    <a href="{{ route('reminders.edit', $reminder) }}" class="btn-ghost px-2.5 py-1.5 text-xs"
                       title="تعديل التذكير" aria-label="تعديل التذكير">
                        <x-icon name="pencil" class="h-4 w-4" />
                    </a>

                    <form method="POST" action="{{ route('reminders.toggle', $reminder) }}">
                        @csrf
                        <button type="submit" class="btn-ghost px-3 py-1.5 text-xs">تم</button>
                    </form>

                    <form method="POST" action="{{ route('reminders.destroy', $reminder) }}"
                          onsubmit="return confirm('حذف التذكير؟')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger px-2.5 py-1.5 text-xs" title="حذف التذكير" aria-label="حذف التذكير">
                            <x-icon name="trash" class="h-4 w-4" />
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif

    @if ($done->isNotEmpty())
        <x-card title="خلصت" class="mt-4">
            <ul class="divide-y divide-stone-100">
                @foreach ($done as $reminder)
                    <li class="flex flex-wrap items-center gap-3 py-2">
                        <x-icon name="check" class="h-4 w-4 text-brand-600" />
                        <span class="min-w-0 flex-1 truncate text-sm text-stone-500 line-through">{{ $reminder->title }}</span>
                        <span class="text-xs text-stone-500">
                            @if ($reminder->completed_at)
                                اتعلم تم: {{ $reminder->completed_at->translatedFormat('j M Y — g:i A') }}
                            @else
                                <span class="text-stone-400">تاريخ الإتمام مش مسجل</span>
                            @endif
                        </span>
                        <form method="POST" action="{{ route('reminders.toggle', $reminder) }}">
                            @csrf
                            <button type="submit" class="text-xs font-semibold text-stone-500 hover:text-brand-700">رجّعه</button>
                        </form>
                        <form method="POST" action="{{ route('reminders.destroy', $reminder) }}"
                              onsubmit="return confirm('حذف التذكير؟')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-700">حذف</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        </x-card>
    @endif
@endsection
