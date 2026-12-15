@extends('layouts.app')

@section('title', 'الميزانية')

@section('content')
    <x-page-header title="الميزانية" :subtitle="$month->translatedFormat('F Y')">
        <x-slot:actions>
            <form method="GET" class="flex items-center gap-2">
                <input type="month" name="month" value="{{ $month->format('Y-m') }}" class="field-input py-1.5 text-sm">
                <button type="submit" class="btn-ghost shrink-0">اعرض</button>
            </form>
        </x-slot:actions>
    </x-page-header>

    <div class="grid gap-4 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <x-card :title="'مصروف '.$month->translatedFormat('F Y')">
                <div class="grid gap-3 sm:grid-cols-3">
                    <div class="rounded-xl bg-stone-50 p-3">
                        <p class="text-xs text-stone-500">المصروف</p>
                        <p class="mt-1 text-lg font-bold text-stone-900">{{ number_format($summary['spent'], 2) }}</p>
                    </div>
                    <div class="rounded-xl bg-stone-50 p-3">
                        <p class="text-xs text-stone-500">الميزانية</p>
                        <p class="mt-1 text-lg font-bold text-stone-900">{{ $summary['amount'] !== null ? number_format($summary['amount'], 2) : '—' }}</p>
                    </div>
                    <div @class(['rounded-xl p-3', 'bg-red-50' => $summary['over_budget'], 'bg-brand-50' => ! $summary['over_budget']])>
                        <p class="text-xs text-stone-500">الفاضل</p>
                        <p @class(['mt-1 text-lg font-bold', 'text-red-700' => $summary['over_budget'], 'text-brand-800' => ! $summary['over_budget']])>
                            {{ $summary['remaining'] !== null ? number_format($summary['remaining'], 2) : '—' }}
                        </p>
                    </div>
                </div>

                @if ($summary['percent'] !== null)
                    <div class="mt-4">
                        <div class="h-2.5 w-full overflow-hidden rounded-full bg-stone-100">
                            <div @class(['h-full rounded-full', 'bg-red-500' => $summary['over_budget'], 'bg-brand-600' => ! $summary['over_budget']])
                                 style="width: {{ min(100, $summary['percent']) }}%"></div>
                        </div>
                        <p class="mt-1 text-xs text-stone-500">{{ $summary['percent'] }}% من الميزانية مستخدم.</p>
                    </div>
                @endif

                @if ($summary['by_category']->isNotEmpty())
                    <div class="mt-5">
                        <p class="mb-2 text-sm font-semibold text-stone-700">توزيع التصنيفات</p>
                        <ul class="space-y-2">
                            @foreach ($summary['by_category'] as $row)
                                <li class="flex items-center gap-2 text-sm">
                                    <span class="h-2.5 w-2.5 shrink-0 rounded-full" style="background-color: {{ $row['color'] }}"></span>
                                    <span class="min-w-0 flex-1 truncate text-stone-600">{{ $row['name'] }}</span>
                                    <span class="font-medium text-stone-800">{{ number_format($row['total'], 2) }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </x-card>
        </div>

        <x-card title="حدد ميزانية الشهر">
            <form method="POST" action="{{ route('budgets.update') }}" class="space-y-3">
                @csrf
                @method('PUT')

                <x-field name="month" label="الشهر">
                    <x-input name="month" type="month" :value="$month->format('Y-m')" required />
                </x-field>

                <x-field name="amount" label="المبلغ">
                    <x-input name="amount" type="number" step="0.01" min="0"
                             :value="$summary['amount'] !== null ? number_format($summary['amount'], 2, '.', '') : null" required />
                </x-field>

                <x-field name="notes" label="ملاحظات">
                    <x-input name="notes" :value="$summary['budget']->notes ?? null" />
                </x-field>

                <button type="submit" class="btn-primary w-full">حفظ الميزانية</button>
            </form>

            @if ($summary['budget'])
                <form method="POST" action="{{ route('budgets.destroy') }}" class="mt-2"
                      onsubmit="return confirm('حذف ميزانية الشهر؟')">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="month" value="{{ $month->format('Y-m') }}">
                    <button type="submit" class="btn-danger w-full">حذف ميزانية الشهر</button>
                </form>
            @endif
        </x-card>
    </div>

    @if ($history->isNotEmpty())
        <x-card title="آخر الميزانيات" class="mt-4">
            <ul class="divide-y divide-stone-100 text-sm">
                @foreach ($history as $budget)
                    <li class="flex items-center justify-between py-2">
                        <a href="{{ route('budgets.index', ['month' => $budget->month->format('Y-m')]) }}" class="text-stone-700 hover:text-brand-700">
                            {{ $budget->month->translatedFormat('F Y') }}
                        </a>
                        <span class="font-medium text-stone-800">{{ number_format((float) $budget->amount, 2) }} ج.م</span>
                    </li>
                @endforeach
            </ul>
        </x-card>
    @endif
@endsection
