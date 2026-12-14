@php($editing = $subscription->exists)

<form method="POST"
      action="{{ $editing ? route('subscriptions.update', $subscription) : route('subscriptions.store') }}"
      class="space-y-4">
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <div class="grid gap-4 sm:grid-cols-2">
        <x-field name="name" label="اسم الاشتراك">
            <x-input name="name" :value="$subscription->name" required autofocus placeholder="مثال: Google Flow" />
        </x-field>

        <x-field name="amount" label="المبلغ">
            <x-input name="amount" type="number" step="0.01" min="0" :value="$subscription->amount" required />
        </x-field>

        <x-field name="currency" label="العملة">
            <x-select name="currency" :options="\App\Support\Money::CURRENCIES" :selected="$subscription->currency ?? \App\Support\Money::DEFAULT" />
        </x-field>

        <x-field name="cycle" label="دورة التجديد">
            <x-select name="cycle" :options="\App\Models\Subscription::CYCLES" :selected="$subscription->cycle ?? 'monthly'" />
        </x-field>

        <x-field name="next_renewal_at" label="التجديد الجاي">
            <x-input name="next_renewal_at" type="date"
                     :value="optional($subscription->next_renewal_at)->toDateString() ?? now()->addMonth()->toDateString()" required />
        </x-field>

        <x-field name="remind_days_before" label="فكّرني قبلها بكام يوم">
            <x-input name="remind_days_before" type="number" min="0" max="60" :value="$subscription->remind_days_before ?? 3" required />
        </x-field>

        <x-field name="category_id" label="التصنيف">
            <x-select name="category_id" :options="$categories->pluck('name', 'id')->all()"
                      :selected="$subscription->category_id" placeholder="بدون تصنيف" />
        </x-field>

        <label class="flex items-center gap-2 self-end pb-2 text-sm text-stone-600">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $subscription->is_active ?? true))
                   class="h-4 w-4 rounded border-stone-300 text-brand-700 focus:ring-brand-600">
            الاشتراك شغال
        </label>
    </div>

    <x-field name="notes" label="ملاحظات">
        <x-textarea name="notes" :value="$subscription->notes" rows="3" />
    </x-field>

    <div class="flex flex-wrap items-center gap-2">
        <button type="submit" class="btn-primary">{{ $editing ? 'حفظ التعديل' : 'أضف الاشتراك' }}</button>
        <a href="{{ route('subscriptions.index') }}" class="btn-ghost">رجوع</a>
    </div>
</form>
