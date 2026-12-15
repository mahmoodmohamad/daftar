@extends('layouts.app')

@section('title', 'الاشتراكات')

@section('content')
    <x-page-header title="الاشتراكات" :subtitle="'تقدير شهري: '.number_format($monthly, 2).' ج.م'">
        <x-slot:actions>
            <a href="{{ route('subscriptions.create') }}" class="btn-primary">
                <x-icon name="plus" class="h-4 w-4" /> اشتراك جديد
            </a>
        </x-slot:actions>
    </x-page-header>

    @if ($upcoming->isNotEmpty())
        <div class="mb-4 rounded-2xl bg-amber-50 p-4 ring-1 ring-amber-200">
            <p class="mb-2 text-sm font-semibold text-amber-800">هتتجدد خلال ٣٠ يوم</p>
            <ul class="space-y-1 text-sm text-amber-900">
                @foreach ($upcoming as $item)
                    <li class="flex items-center justify-between gap-2">
                        <span>{{ $item->name }}</span>
                        <span class="text-xs font-semibold">{{ $item->next_renewal_at->translatedFormat('j M') }} — {{ number_format((float) $item->amount, 2) }} {{ $item->currency }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($subscriptions->isEmpty())
        <x-empty title="مفيش اشتراكات" hint="سجّل كل حاجة بتتجدد عشان متتفاجئش بالخصم." icon="card" />
    @else
        <div class="overflow-x-auto rounded-2xl bg-white shadow-sm ring-1 ring-stone-200/70">
            <table class="min-w-full divide-y divide-stone-100 text-sm">
                <thead class="bg-stone-50 text-xs text-stone-500">
                    <tr>
                        <th class="px-4 py-2.5 text-start font-medium">الاشتراك</th>
                        <th class="px-4 py-2.5 text-start font-medium">المبلغ</th>
                        <th class="px-4 py-2.5 text-start font-medium">الدورة</th>
                        <th class="px-4 py-2.5 text-start font-medium">التجديد الجاي</th>
                        <th class="px-4 py-2.5 text-start font-medium">الحالة</th>
                        <th class="px-4 py-2.5"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @foreach ($subscriptions as $subscription)
                        <tr @class(['hover:bg-stone-50/70', 'opacity-60' => ! $subscription->is_active])>
                            <td class="px-4 py-2.5 font-medium text-stone-800">
                                <a href="{{ route('subscriptions.edit', $subscription) }}" class="hover:text-brand-700">{{ $subscription->name }}</a>
                            </td>
                            <td class="px-4 py-2.5 text-stone-600">{{ \App\Support\Money::format($subscription->amount, $subscription->currency) }}</td>
                            <td class="px-4 py-2.5 text-stone-600">{{ \App\Models\Subscription::CYCLES[$subscription->cycle] ?? $subscription->cycle }}</td>
                            <td class="px-4 py-2.5 text-stone-600">
                                {{ $subscription->next_renewal_at->translatedFormat('j M Y') }}
                                <span class="text-xs text-stone-400">({{ $subscription->daysUntilRenewal() }} يوم)</span>
                            </td>
                            <td class="px-4 py-2.5">
                                @if ($subscription->is_active)
                                    <span class="chip bg-emerald-50 text-emerald-700">شغال</span>
                                @else
                                    <span class="chip bg-stone-100 text-stone-600">موقوف</span>
                                @endif
                            </td>
                            <td class="px-4 py-2.5 text-end">
                                <div class="flex justify-end">
                                    <x-row-actions :edit="route('subscriptions.edit', $subscription)" :destroy="route('subscriptions.destroy', $subscription)" label="الاشتراك" />
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $subscriptions->links() }}</div>
    @endif
@endsection
