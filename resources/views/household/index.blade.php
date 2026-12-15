@extends('layouts.app')

@section('title', 'طلبات البيت')

@section('content')
    <x-page-header title="طلبات البيت" :subtitle="'قيمة الطلبات المفتوحة: '.number_format($openTotal, 2).' ج.م'">
        <x-slot:actions>
            <a href="{{ route('household.create') }}" class="btn-primary">
                <x-icon name="plus" class="h-4 w-4" /> طلب جديد
            </a>
        </x-slot:actions>
    </x-page-header>

    <div class="mb-4 flex flex-wrap items-center gap-2">
        <a href="{{ route('household.index') }}" @class(['chip', 'bg-brand-700 text-white' => $status === '', 'bg-white text-stone-600 ring-1 ring-stone-200' => $status !== ''])>
            المفتوح
        </a>
        @foreach (\App\Models\HouseholdRequest::STATUSES as $key => $label)
            <a href="{{ route('household.index', ['status' => $key]) }}"
               @class(['chip', 'bg-brand-700 text-white' => $status === $key, 'bg-white text-stone-600 ring-1 ring-stone-200' => $status !== $key])>
                {{ $label }} ({{ $counts[$key] ?? 0 }})
            </a>
        @endforeach
    </div>

    @if ($requests->isEmpty())
        <x-empty title="مفيش طلبات" hint="أي حاجة محتاجة تتجاب للبيت، سجّلها هنا قبل ما تنسى." icon="basket" />
    @else
        <div class="space-y-2">
            @foreach ($requests as $item)
                <div class="card flex flex-wrap items-center gap-3 py-3">
                    <div class="min-w-0 flex-1">
                        <a href="{{ route('household.edit', $item) }}" class="block truncate text-sm font-semibold text-stone-800 hover:text-brand-700">
                            {{ $item->title }}
                        </a>
                        <p class="truncate text-xs text-stone-500">
                            @if ($item->category) {{ $item->category->name }} · @endif
                            @if ($item->assignee) {{ $item->assignee }} · @endif
                            @if ($item->needed_by) قبل {{ $item->needed_by->translatedFormat('j M') }} @endif
                            @if ($item->expense) · اتحول لمصروف @endif
                        </p>
                    </div>

                    @if ($item->estimated_amount)
                        <span class="text-sm font-semibold text-stone-800">{{ \App\Support\Money::format($item->estimated_amount, $item->currency) }}</span>
                    @endif

                    <x-status :value="$item->status" :map="\App\Models\HouseholdRequest::STATUSES" :tones="['needed' => 'bg-rose-50 text-rose-700', 'ordered' => 'bg-amber-50 text-amber-700', 'bought' => 'bg-sky-50 text-sky-700', 'done' => 'bg-emerald-50 text-emerald-700']" />

                    @if ($item->isOpen() && $item->estimated_amount && ! $item->expense)
                        <form method="POST" action="{{ route('household.convert', $item) }}">
                            @csrf
                            <button type="submit" class="btn-ghost px-3 py-1.5 text-xs">حوّله لمصروف</button>
                        </form>
                    @endif

                    <x-row-actions :edit="route('household.edit', $item)" :destroy="route('household.destroy', $item)" label="الطلب" />
                </div>
            @endforeach
        </div>

        <div class="mt-4">{{ $requests->links() }}</div>
    @endif
@endsection
