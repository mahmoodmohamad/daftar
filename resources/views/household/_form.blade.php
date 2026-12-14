@php($editing = $item->exists)

<form method="POST"
      action="{{ $editing ? route('household.update', $item) : route('household.store') }}"
      class="space-y-4">
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <x-field name="title" label="المطلوب إيه؟">
        <x-input name="title" :value="$item->title" required autofocus placeholder="مثال: سلك كهربا ٣ متر" />
    </x-field>

    <div class="grid gap-4 sm:grid-cols-2">
        <x-field name="estimated_amount" label="المبلغ التقديري">
            <x-input name="estimated_amount" type="number" step="0.01" min="0" :value="$item->estimated_amount" />
        </x-field>

        <x-field name="currency" label="العملة">
            <x-select name="currency" :options="\App\Support\Money::CURRENCIES" :selected="$item->currency ?? \App\Support\Money::DEFAULT" />
        </x-field>

        <x-field name="status" label="الحالة">
            <x-select name="status" :options="\App\Models\HouseholdRequest::STATUSES" :selected="$item->status ?? 'needed'" />
        </x-field>

        <x-field name="assignee" label="المسؤول">
            <x-input name="assignee" :value="$item->assignee" placeholder="مين هجيبه؟" />
        </x-field>

        <x-field name="needed_by" label="مطلوب قبل">
            <x-input name="needed_by" type="date" :value="optional($item->needed_by)->toDateString()" />
        </x-field>

        <x-field name="category_id" label="التصنيف">
            <x-select name="category_id" :options="$categories->pluck('name', 'id')->all()"
                      :selected="$item->category_id" placeholder="بدون تصنيف" />
        </x-field>
    </div>

    <x-field name="notes" label="ملاحظات">
        <x-textarea name="notes" :value="$item->notes" rows="3" />
    </x-field>

    <div class="flex flex-wrap items-center gap-2">
        <button type="submit" class="btn-primary">{{ $editing ? 'حفظ التعديل' : 'أضف الطلب' }}</button>
        <a href="{{ route('household.index') }}" class="btn-ghost">رجوع</a>
    </div>
</form>
