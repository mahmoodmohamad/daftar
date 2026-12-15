@extends('layouts.app')

@section('title', 'العادات')

@section('content')
    <x-page-header title="العادات" subtitle="سلسلة أيام بتتبني مرة واحدة كل يوم.">
        <x-slot:actions>
            <a href="{{ route('habits.create') }}" class="btn-primary">
                <x-icon name="plus" class="h-4 w-4" /> عادة جديدة
            </a>
        </x-slot:actions>
    </x-page-header>

    @if ($habits->isEmpty())
        <x-empty title="مفيش عادات" hint="ابدأ بعادة واحدة صغيرة تقدر تكملها كل يوم." icon="fire" />
    @else
        <div class="grid gap-3 sm:grid-cols-2">
            @foreach ($habits as $row)
                <div @class(['card', 'opacity-60' => ! $row['habit']->is_active])>
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="h-3 w-3 rounded-full" style="background-color: {{ $row['habit']->color }}"></span>
                            <a href="{{ route('habits.edit', $row['habit']) }}" class="text-sm font-semibold text-stone-800 hover:text-brand-700">
                                {{ $row['habit']->name }}
                            </a>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <form method="POST" action="{{ route('habits.toggle', $row['habit']) }}">
                                @csrf
                                <button type="submit"
                                        @class([
                                            'rounded-full px-3 py-1 text-xs font-semibold ring-1',
                                            'bg-brand-700 text-white ring-brand-700' => $row['done_today'],
                                            'bg-white text-stone-600 ring-stone-300 hover:text-brand-700' => ! $row['done_today'],
                                        ])>
                                    {{ $row['done_today'] ? 'تم النهاردة' : 'سجّل النهاردة' }}
                                </button>
                            </form>
                            <x-row-actions :edit="route('habits.edit', $row['habit'])" :destroy="route('habits.destroy', $row['habit'])" label="العادة" />
                        </div>
                    </div>

                    <div class="mt-3 flex items-center gap-1.5">
                        @foreach ($row['last7'] as $day)
                            <span class="flex flex-col items-center gap-1">
                                <span @class(['grid h-7 w-7 place-items-center rounded-full text-[10px]', 'bg-brand-600 text-white' => $day['done'], 'bg-stone-100 text-stone-400' => ! $day['done']])>
                                    {{ $day['done'] ? '✓' : '' }}
                                </span>
                                <span class="text-[10px] text-stone-400">{{ $day['date']->translatedFormat('D') }}</span>
                            </span>
                        @endforeach
                    </div>

                    <div class="mt-3 flex items-center justify-between text-xs text-stone-500">
                        <span>سلسلة حالية: <b class="text-stone-800">{{ $row['streak'] }}</b> يوم</span>
                        <span>أطول سلسلة: <b class="text-stone-800">{{ $row['longest'] }}</b></span>
                        <span>{{ $row['week']['done'] }}/{{ $row['week']['target'] }} الأسبوع ده</span>
                    </div>

                    <div class="mt-2 h-1.5 w-full overflow-hidden rounded-full bg-stone-100">
                        <div class="h-full rounded-full bg-brand-600" style="width: {{ $row['week']['percent'] }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
