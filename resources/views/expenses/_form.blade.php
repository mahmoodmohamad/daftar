@php($editing = $expense->exists)
@php($currencyOptions = \App\Support\Money::CURRENCIES)

<form method="POST"
      action="{{ $editing ? route('expenses.update', $expense) : route('expenses.store') }}"
      class="space-y-4">
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <div class="grid gap-4 sm:grid-cols-2">
        <x-field name="title" label="على إيه؟">
            <x-input name="title" :value="$expense->title" required autofocus placeholder="مثال: فاتورة الكهرباء" />
        </x-field>

        <x-field name="amount" label="المبلغ">
            <x-input name="amount" type="number" step="0.01" min="0.01" :value="$expense->amount" required />
        </x-field>

        <x-field name="spent_at" label="التاريخ">
            <x-input name="spent_at" type="date"
                     :value="optional($expense->spent_at)->toDateString() ?? now()->toDateString()" required />
        </x-field>

        <x-field name="category_id" label="التصنيف">
            <x-select name="category_id" :options="$categories->pluck('name', 'id')->all()"
                      :selected="$expense->category_id" placeholder="بدون تصنيف" />
        </x-field>

        <x-field name="currency" label="العملة">
            <x-select name="currency" :options="$currencyOptions" :selected="$expense->currency ?? \App\Support\Money::DEFAULT" />
        </x-field>

        <x-field name="payment_method" label="طريقة الدفع" hint="كاش، فيزا، محفظة…">
            <x-input name="payment_method" :value="$expense->payment_method" placeholder="كاش" />
        </x-field>
    </div>

    <x-field name="notes" label="ملاحظات">
        <x-textarea name="notes" :value="$expense->notes" rows="3" />
    </x-field>

    <div class="flex flex-wrap items-center gap-2">
        <button type="submit" class="btn-primary">{{ $editing ? 'حفظ التعديل' : 'سجّل المصروف' }}</button>
        <a href="{{ route('expenses.index') }}" class="btn-ghost">رجوع</a>
    </div>
</form>
