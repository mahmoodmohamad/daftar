@extends('layouts.app')

@section('title', 'التقارير')

@section('content')
    <x-page-header title="التقارير" :subtitle="$from->translatedFormat('j M Y').' — '.$to->translatedFormat('j M Y')">
        <x-slot:actions>
            <form method="GET" class="flex flex-wrap items-center gap-2">
                <input type="date" name="from" value="{{ $from->toDateString() }}" class="field-input py-1.5 text-sm">
                <input type="date" name="to" value="{{ $to->toDateString() }}" class="field-input py-1.5 text-sm">
                <button type="submit" class="btn-ghost shrink-0">اعرض</button>
            </form>
        </x-slot:actions>
    </x-page-header>

    <div class="mb-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <div class="card">
            <p class="text-xs text-stone-500">إجمالي المصروفات</p>
            <p class="mt-1 text-xl font-bold text-stone-900">{{ number_format($total, 2) }} <span class="text-sm font-medium text-stone-500">ج.م</span></p>
        </div>
        <div class="card">
            <p class="text-xs text-stone-500">عدد المصروفات</p>
            <p class="mt-1 text-xl font-bold text-stone-900">{{ number_format($count) }}</p>
        </div>
        <div class="card">
            <p class="text-xs text-stone-500">متوسط المصروف</p>
            <p class="mt-1 text-xl font-bold text-stone-900">{{ number_format($average, 2) }} <span class="text-sm font-medium text-stone-500">ج.م</span></p>
        </div>
        <div class="card">
            <p class="text-xs text-stone-500">أعلى شهر</p>
            @php
                $topMonth = $monthly->sortByDesc('value')->first();
            @endphp
            <p class="mt-1 text-xl font-bold text-stone-900">{{ $topMonth && $topMonth['value'] > 0 ? number_format($topMonth['value'], 2) : '—' }}</p>
            <p class="text-xs text-stone-500">{{ $topMonth && $topMonth['value'] > 0 ? $topMonth['label'] : '' }}</p>
        </div>
    </div>

    <div class="grid gap-4 lg:grid-cols-2">
        <x-card title="المصروف حسب الشهر">
            @php
                $maxMonth = max($monthly->max('value') ?? 0, 1);
            @endphp
            @if ($monthly->isEmpty())
                <x-empty title="مفيش بيانات في الفترة دي" hint="غيّر التاريخ من فوق." icon="chart" />
            @else
                <div class="flex h-48 items-end gap-2">
                    @foreach ($monthly as $row)
                        <div class="flex h-full flex-1 flex-col items-center justify-end gap-1">
                            <span class="text-[10px] text-stone-500">{{ $row['value'] > 0 ? number_format($row['value'], 0) : '' }}</span>
                            <div class="w-full rounded-t-lg bg-brand-600" style="height: {{ max(2, (int) round($row['value'] / $maxMonth * 100)) }}%"></div>
                            <span class="shrink-0 text-[10px] text-stone-500">{{ $row['short'] }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-card>

        <x-card title="التوزيع حسب التصنيف">
            @php
                $catTotal = (float) $byCategory->sum('value');
            @endphp
            @if ($catTotal <= 0)
                <x-empty title="مفيش بيانات في الفترة دي" hint="غيّر التاريخ من فوق." icon="chart" />
            @else
                @php
                    $radius = 60;
                    $circumference = 2 * M_PI * $radius;
                    $offset = 0.0;
                    $segments = $byCategory->map(function (array $row) use ($catTotal, $circumference, &$offset) {
                        $length = $row['value'] / $catTotal * $circumference;
                        $segment = [
                            'dash' => round($length, 2),
                            'gap' => round($circumference - $length, 2),
                            'offset' => round(-$offset, 2),
                            'color' => $row['color'],
                            'name' => $row['name'],
                            'percent' => (int) round($row['value'] / $catTotal * 100),
                        ];
                        $offset += $length;

                        return $segment;
                    });
                @endphp
                <div class="flex flex-wrap items-center gap-6">
                    <svg viewBox="0 0 160 160" class="h-44 w-44 shrink-0">
                        <circle cx="80" cy="80" r="{{ $radius }}" fill="none" stroke="#f5f5f4" stroke-width="22" />
                        @foreach ($segments as $segment)
                            <circle cx="80" cy="80" r="{{ $radius }}" fill="none"
                                    stroke="{{ $segment['color'] }}" stroke-width="22"
                                    stroke-dasharray="{{ $segment['dash'] }} {{ $segment['gap'] }}"
                                    stroke-dashoffset="{{ $segment['offset'] }}"
                                    transform="rotate(-90 80 80)" />
                        @endforeach
                        <text x="80" y="76" text-anchor="middle" fill="#78716c" font-size="10">الإجمالي</text>
                        <text x="80" y="92" text-anchor="middle" fill="#1c1917" font-size="13" font-weight="700">{{ number_format($catTotal, 0) }}</text>
                    </svg>
                    <ul class="min-w-0 flex-1 space-y-1.5 text-sm">
                        @foreach ($segments as $segment)
                            <li class="flex items-center gap-2">
                                <span class="h-2.5 w-2.5 shrink-0 rounded-full" style="background-color: {{ $segment['color'] }}"></span>
                                <span class="min-w-0 flex-1 truncate text-stone-700">{{ $segment['name'] }}</span>
                                <span class="text-xs text-stone-500">{{ $segment['percent'] }}%</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </x-card>

        <x-card title="المصروف اليومي — آخر ٣٠ يوم">
            @php
                $maxDaily = max($daily->max('value') ?? 0, 1);
                $points = $daily->values()->map(function (array $row, int $i) use ($daily, $maxDaily) {
                    $x = $daily->count() > 1 ? $i / ($daily->count() - 1) * 100 : 0;

                    return round($x, 2).','.round(100 - ($row['value'] / $maxDaily * 100), 2);
                })->implode(' ');
            @endphp
            <svg viewBox="0 0 100 100" preserveAspectRatio="none" class="h-44 w-full">
                <polygon points="0,100 {{ $points }} 100,100" fill="rgba(15,118,110,0.10)" />
                <polyline points="{{ $points }}" fill="none" stroke="#0f766e" stroke-width="1.6" vector-effect="non-scaling-stroke" stroke-linejoin="round" />
            </svg>
            <div class="mt-1 flex justify-between text-[10px] text-stone-500">
                <span>{{ $daily->first()['label'] ?? '' }}</span>
                <span>أعلى يوم: {{ number_format($daily->max('value') ?? 0, 2) }} ج.م</span>
                <span>{{ $daily->last()['label'] ?? '' }}</span>
            </div>
        </x-card>

        <x-card title="أعلى التصنيفات">
            @if ($byCategory->isEmpty())
                <x-empty title="مفيش بيانات في الفترة دي" hint="غيّر التاريخ من فوق." icon="chart" />
            @else
                @php
                    $topCats = $byCategory->take(6);
                @endphp
                @php
                    $topValue = max($topCats->max('value') ?? 0, 1);
                @endphp
                <ul class="space-y-3">
                    @foreach ($topCats as $row)
                        <li>
                            <div class="mb-1 flex items-center justify-between text-xs">
                                <span class="font-medium text-stone-700">{{ $row['name'] }}</span>
                                <span class="text-stone-500">{{ number_format($row['value'], 2) }} ج.م · {{ $row['count'] }} مرة</span>
                            </div>
                            <div class="h-2 w-full overflow-hidden rounded-full bg-stone-100">
                                <div class="h-full rounded-full" style="width: {{ max(2, (int) round($row['value'] / $topValue * 100)) }}%; background-color: {{ $row['color'] }}"></div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-card>

        <x-card title="الميزانية مقابل الفعلي">
            @if ($budgetSeries->isEmpty())
                <x-empty title="مفيش ميزانيات في الفترة دي" hint="حدد ميزانية الشهر من صفحة الميزانية." icon="chart" />
            @else
                @php
                    $maxBudget = max($budgetSeries->max('budget'), $budgetSeries->max('actual'), 1);
                @endphp
                <ul class="space-y-4">
                    @foreach ($budgetSeries as $row)
                        <li>
                            <div class="mb-1 flex items-center justify-between text-xs">
                                <span class="font-medium text-stone-700">{{ $row['label'] }}</span>
                                <span @class(['text-stone-500', 'text-red-600 font-semibold' => $row['actual'] > $row['budget']])>
                                    {{ number_format($row['actual'], 0) }} من {{ number_format($row['budget'], 0) }}
                                </span>
                            </div>
                            <div class="space-y-1">
                                <div class="h-2.5 w-full overflow-hidden rounded-full bg-stone-100">
                                    <div class="h-full rounded-full bg-stone-400" style="width: {{ max(2, (int) round($row['budget'] / $maxBudget * 100)) }}%"></div>
                                </div>
                                <div class="h-2.5 w-full overflow-hidden rounded-full bg-stone-100">
                                    <div @class(['h-full rounded-full', 'bg-red-500' => $row['actual'] > $row['budget'], 'bg-brand-600' => $row['actual'] <= $row['budget']])
                                         style="width: {{ max(2, (int) round($row['actual'] / $maxBudget * 100)) }}%"></div>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
                <p class="mt-3 text-[11px] text-stone-500">الشريط الرمادي = الميزانية، والملون = الفعلي.</p>
            @endif
        </x-card>

        <x-card title="العادات — آخر ٣٠ يوم">
            @if ($habitStats->isEmpty())
                <x-empty title="مفيش عادات مسجلة" hint="ضيف عادة من صفحة العادات." icon="fire" />
            @else
                <ul class="space-y-3">
                    @foreach ($habitStats as $row)
                        <li>
                            <div class="mb-1 flex items-center justify-between text-xs">
                                <span class="font-medium text-stone-700">{{ $row['name'] }}</span>
                                <span class="text-stone-500">{{ $row['done'] }} من ٣٠ يوم</span>
                            </div>
                            <div class="h-2 w-full overflow-hidden rounded-full bg-stone-100">
                                <div class="h-full rounded-full" style="width: {{ max(2, $row['rate']) }}%; background-color: {{ $row['color'] }}"></div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-card>

        <x-card title="تقديمات الوظائف حسب الحالة">
            @php
                $maxStatus = max($applicationStats->max('count') ?? 0, 1);
            @endphp
            <ul class="space-y-3">
                @foreach ($applicationStats as $row)
                    <li>
                        <div class="mb-1 flex items-center justify-between text-xs">
                            <span class="font-medium text-stone-700">{{ $row['name'] }}</span>
                            <span class="text-stone-500">{{ $row['count'] }}</span>
                        </div>
                        <div class="h-2 w-full overflow-hidden rounded-full bg-stone-100">
                            <div class="h-full rounded-full bg-brand-600" style="width: {{ max(2, (int) round($row['count'] / $maxStatus * 100)) }}%"></div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </x-card>
    </div>
@endsection
