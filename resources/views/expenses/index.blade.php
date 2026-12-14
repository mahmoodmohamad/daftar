@extends('layouts.app')

@section('title', 'المصروفات')

@section('content')
    <x-page-header title="المصروفات" :subtitle="'إجمالي الصفحة: '.number_format($total, 2).' ج.م'">
        <x-slot:actions>
            <a href="{{ route('budgets.index') }}" class="btn-ghost">الميزانية</a>
            <a href="{{ route('expenses.create') }}" class="btn-primary">
                <x-icon name="plus" class="h-4 w-4" /> مصروف جديد
            </a>
        </x-slot:actions>
    </x-page-header>

    <form method="GET" class="mb-4 grid gap-2 sm:grid-cols-4">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="دوّر بالاسم…" class="field-input">
        <select name="category" class="field-input">
            <option value="">كل التصنيفات</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <input type="date" name="from" value="{{ request('from') }}" class="field-input">
        <div class="flex gap-2">
            <input type="date" name="to" value="{{ request('to') }}" class="field-input">
            <button type="submit" class="btn-ghost shrink-0">فلتر</button>
        </div>
    </form>

    @if ($expenses->isEmpty())
        <x-empty title="مفيش مصروفات" hint="ابدأ بتسجيل أول مصروف، وكل حاجة هتتحسب في الميزانية لوحدها." icon="wallet" />
    @else
        <div class="overflow-x-auto rounded-2xl bg-white shadow-sm ring-1 ring-stone-200/70">
            <table class="min-w-full divide-y divide-stone-100 text-sm">
                <thead class="bg-stone-50 text-xs text-stone-500">
                    <tr>
                        <th class="px-4 py-2.5 text-start font-medium">العنوان</th>
                        <th class="px-4 py-2.5 text-start font-medium">التصنيف</th>
                        <th class="px-4 py-2.5 text-start font-medium">التاريخ</th>
                        <th class="px-4 py-2.5 text-start font-medium">المبلغ</th>
                        <th class="px-4 py-2.5"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @foreach ($expenses as $expense)
                        <tr class="hover:bg-stone-50/70">
                            <td class="px-4 py-2.5">
                                <a href="{{ route('expenses.edit', $expense) }}" class="font-medium text-stone-800 hover:text-brand-700">{{ $expense->title }}</a>
                                @if ($expense->household_request_id)
                                    <span class="chip ms-2 bg-brand-50 text-brand-700">من طلبات البيت</span>
                                @endif
                            </td>
                            <td class="px-4 py-2.5 text-stone-600">
                                @if ($expense->category)
                                    <span class="inline-flex items-center gap-1.5">
                                        <span class="h-2 w-2 rounded-full" style="background-color: {{ $expense->category->color }}"></span>
                                        {{ $expense->category->name }}
                                    </span>
                                @else
                                    <span class="text-stone-400">بدون تصنيف</span>
                                @endif
                            </td>
                            <td class="px-4 py-2.5 text-stone-600">{{ $expense->spent_at->translatedFormat('j M Y') }}</td>
                            <td class="px-4 py-2.5 font-semibold text-stone-800">{{ \App\Support\Money::format($expense->amount, $expense->currency) }}</td>
                            <td class="px-4 py-2.5 text-end">
                                <form method="POST" action="{{ route('expenses.destroy', $expense) }}"
                                      onsubmit="return confirm('متأكد إنك عايز تحذف المصروف ده؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:underline">حذف</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $expenses->links() }}</div>
    @endif
@endsection
