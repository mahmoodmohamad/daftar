@extends('layouts.app')

@section('title', 'الرئيسية')

@section('content')
    <x-page-header
        :title="'أهلاً، '.str(auth()->user()->name)->before(' ')"
        :subtitle="now()->translatedFormat('l، j F Y')" />

    <div class="grid grid-cols-2 gap-3 xl:grid-cols-4">
        <x-stat label="مصروف الشهر" :value="number_format($budget['spent'], 2).' ج.م'" icon="wallet" tone="brand"
                :hint="$budget['month']->translatedFormat('F Y')" />
        <x-stat label="فاضل من الميزانية" icon="chart" tone="amber"
                :value="$budget['remaining'] !== null ? number_format($budget['remaining'], 2).' ج.م' : 'مش محددة'"
                :hint="$budget['percent'] !== null ? $budget['percent'].'% مستخدم' : 'حدد ميزانية الشهر'" />
        <x-stat label="تذكيرات قريبة" :value="$reminders->count()" icon="bell" tone="rose"
                :hint="$overdue_count > 0 ? $overdue_count.' فاتوا ميعادهم' : 'مفيش حاجة فايتة'" />
        <x-stat label="عادات النهاردة" :value="$habits->where('done_today', true)->count().' / '.$habits->count()" icon="fire" tone="sky"
                hint="سلسلة أيام بتتبني كل يوم" />
    </div>

    <div class="mt-4 grid gap-4 lg:grid-cols-3">
        <x-card title="الميزانية" :subtitle="$budget['month']->translatedFormat('F Y')" class="lg:col-span-2">
            <x-slot:action>
                <a href="{{ route('budgets.index') }}" class="text-xs font-semibold text-brand-700 hover:underline">التفاصيل</a>
            </x-slot:action>

            @if ($budget['amount'])
                <div class="mb-4">
                    <div class="flex items-baseline justify-between text-sm">
                        <span class="font-semibold text-stone-800">{{ number_format($budget['spent'], 2) }} من {{ number_format($budget['amount'], 2) }} ج.م</span>
                        <span @class(['font-semibold', 'text-red-600' => $budget['over_budget'], 'text-brand-700' => ! $budget['over_budget']])>
                            {{ $budget['percent'] }}%
                        </span>
                    </div>
                    <div class="mt-2 h-2.5 w-full overflow-hidden rounded-full bg-stone-100">
                        <div @class(['h-full rounded-full', 'bg-red-500' => $budget['over_budget'], 'bg-brand-600' => ! $budget['over_budget']])
                             style="width: {{ min(100, $budget['percent'] ?? 0) }}%"></div>
                    </div>
                </div>

                @if ($budget['by_category']->isNotEmpty())
                    <ul class="space-y-2">
                        @foreach ($budget['by_category']->take(5) as $row)
                            <li class="flex items-center gap-2 text-sm">
                                <span class="h-2.5 w-2.5 shrink-0 rounded-full" style="background-color: {{ $row['color'] }}"></span>
                                <span class="min-w-0 flex-1 truncate text-stone-600">{{ $row['name'] }}</span>
                                <span class="font-medium text-stone-800">{{ number_format($row['total'], 2) }}</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-sm text-stone-500">مفيش مصروفات متسجلة الشهر ده.</p>
                @endif
            @else
                <x-empty title="مفيش ميزانية للشهر ده" hint="حدد سقف المصروف الشهري وتابع الباقي يوم بيوم." icon="chart" />
                <a href="{{ route('budgets.index') }}" class="btn-primary mt-3 w-full">حدد ميزانية الشهر</a>
            @endif
        </x-card>

        <x-card title="عادات النهاردة">
            <x-slot:action>
                <a href="{{ route('habits.index') }}" class="text-xs font-semibold text-brand-700 hover:underline">الكل</a>
            </x-slot:action>

            @forelse ($habits as $row)
                <div class="flex items-center gap-3 border-b border-stone-100 py-2 last:border-0">
                    <form method="POST" action="{{ route('habits.toggle', $row['habit']) }}">
                        @csrf
                        <button type="submit"
                                @class([
                                    'grid h-8 w-8 place-items-center rounded-full ring-1 transition',
                                    'bg-brand-700 text-white ring-brand-700' => $row['done_today'],
                                    'bg-white text-stone-300 ring-stone-300 hover:text-brand-600' => ! $row['done_today'],
                                ])
                                aria-label="تسجيل {{ $row['habit']->name }}">
                            <x-icon name="check" class="h-4 w-4" />
                        </button>
                    </form>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-medium text-stone-800">{{ $row['habit']->name }}</p>
                        <p class="text-xs text-stone-500">سلسلة {{ $row['streak'] }} يوم — {{ $row['week']['done'] }}/{{ $row['week']['target'] }} الأسبوع ده</p>
                    </div>
                </div>
            @empty
                <p class="text-sm text-stone-500">مفيش عادات لسه. ابدأ بواحدة صغيرة.</p>
            @endforelse
        </x-card>
    </div>

    <div class="mt-4 grid gap-4 lg:grid-cols-2">
        <x-card title="تذكيرات قادمة">
            <x-slot:action>
                <a href="{{ route('reminders.index') }}" class="text-xs font-semibold text-brand-700 hover:underline">الكل</a>
            </x-slot:action>

            @forelse ($reminders as $reminder)
                <div class="flex items-center gap-3 border-b border-stone-100 py-2 last:border-0">
                    <span @class(['h-2 w-2 shrink-0 rounded-full', 'bg-red-500' => $reminder->isOverdue(), 'bg-brand-500' => ! $reminder->isOverdue()])></span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-medium text-stone-800">{{ $reminder->title }}</p>
                        <p class="text-xs text-stone-500">{{ $reminder->remind_at->translatedFormat('j M — g:i A') }}</p>
                    </div>
                    <form method="POST" action="{{ route('reminders.toggle', $reminder) }}">
                        @csrf
                        <button type="submit" class="text-xs font-semibold text-stone-500 hover:text-brand-700">تم</button>
                    </form>
                </div>
            @empty
                <p class="text-sm text-stone-500">مفيش تذكيرات في الأسبوع الجاي.</p>
            @endforelse
        </x-card>

        <x-card title="طلبات البيت" :subtitle="$household_count.' طلب مفتوح'">
            <x-slot:action>
                <a href="{{ route('household.index') }}" class="text-xs font-semibold text-brand-700 hover:underline">الكل</a>
            </x-slot:action>

            @forelse ($household as $item)
                <div class="flex items-center gap-3 border-b border-stone-100 py-2 last:border-0">
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-medium text-stone-800">{{ $item->title }}</p>
                        <p class="text-xs text-stone-500">
                            {{ \App\Models\HouseholdRequest::STATUSES[$item->status] ?? $item->status }}
                            @if ($item->estimated_amount) — {{ \App\Support\Money::format($item->estimated_amount, $item->currency) }} @endif
                        </p>
                    </div>
                    @if ($item->estimated_amount)
                        <form method="POST" action="{{ route('household.convert', $item) }}">
                            @csrf
                            <button type="submit" class="text-xs font-semibold text-brand-700 hover:underline">حوّله لمصروف</button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="text-sm text-stone-500">مفيش طلبات مفتوحة.</p>
            @endforelse
        </x-card>
    </div>

    <div class="mt-4 grid gap-4 lg:grid-cols-3">
        <x-card title="بتقرا إيه دلوقتي">
            @forelse ($reading as $book)
                <div class="border-b border-stone-100 py-2 last:border-0">
                    <p class="truncate text-sm font-medium text-stone-800">{{ $book->title }}</p>
                    <p class="text-xs text-stone-500">{{ $book->author ?: 'بدون مؤلف' }}</p>
                    @if ($book->progress() !== null)
                        <div class="mt-1.5 h-1.5 w-full overflow-hidden rounded-full bg-stone-100">
                            <div class="h-full rounded-full bg-brand-600" style="width: {{ $book->progress() }}%"></div>
                        </div>
                    @endif
                </div>
            @empty
                <p class="text-sm text-stone-500">مفيش كتاب قيد القراءة.</p>
            @endforelse
        </x-card>

        <x-card title="آخر المصروفات">
            @forelse ($recent_expenses as $expense)
                <div class="flex items-center justify-between gap-2 border-b border-stone-100 py-2 last:border-0">
                    <div class="min-w-0">
                        <p class="truncate text-sm font-medium text-stone-800">{{ $expense->title }}</p>
                        <p class="text-xs text-stone-500">{{ $expense->category?->name ?? 'بدون تصنيف' }} — {{ $expense->spent_at->translatedFormat('j M') }}</p>
                    </div>
                    <span class="shrink-0 text-sm font-semibold text-stone-800">{{ number_format((float) $expense->amount, 2) }}</span>
                </div>
            @empty
                <p class="text-sm text-stone-500">مفيش مصروفات لسه.</p>
            @endforelse
        </x-card>

        <x-card title="بتتجدد قريب">
            @forelse ($renewals as $subscription)
                <div class="flex items-center justify-between gap-2 border-b border-stone-100 py-2 last:border-0">
                    <div class="min-w-0">
                        <p class="truncate text-sm font-medium text-stone-800">{{ $subscription->name }}</p>
                        <p class="text-xs text-stone-500">{{ $subscription->next_renewal_at->translatedFormat('j M') }}</p>
                    </div>
                    <span class="shrink-0 text-sm font-semibold text-stone-800">{{ \App\Support\Money::format($subscription->amount, $subscription->currency) }}</span>
                </div>
            @empty
                <p class="text-sm text-stone-500">مفيش تجديدات في ٣٠ يوم.</p>
            @endforelse
            <p class="mt-3 text-xs text-stone-500">تقدير الاشتراكات شهرياً: {{ number_format($subscriptions_monthly, 2) }} ج.م</p>
        </x-card>
    </div>

    <div class="mt-4 grid gap-4 lg:grid-cols-2">
        <x-card title="بنك أفكار الفيديوهات">
            <div class="flex flex-wrap gap-2">
                @foreach (\App\Models\VideoIdea::STATUSES as $key => $label)
                    <a href="{{ route('ideas.index', ['status' => $key]) }}" class="chip bg-stone-100 text-stone-700 hover:bg-brand-50 hover:text-brand-800">
                        {{ $label }}: <span class="font-bold">{{ $idea_counts[$key] ?? 0 }}</span>
                    </a>
                @endforeach
            </div>
        </x-card>

        <x-card title="تقديمات الوظائف">
            <div class="flex flex-wrap gap-2">
                @foreach (\App\Models\JobApplication::STATUSES as $key => $label)
                    <a href="{{ route('applications.index', ['status' => $key]) }}" class="chip bg-stone-100 text-stone-700 hover:bg-brand-50 hover:text-brand-800">
                        {{ $label }}: <span class="font-bold">{{ $application_counts[$key] ?? 0 }}</span>
                    </a>
                @endforeach
            </div>
        </x-card>
    </div>
@endsection
