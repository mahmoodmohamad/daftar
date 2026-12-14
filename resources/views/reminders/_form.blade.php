@php($editing = $reminder->exists)

<form method="POST"
      action="{{ $editing ? route('reminders.update', $reminder) : route('reminders.store') }}"
      class="space-y-4">
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <x-field name="title" label="هتفكرني بإيه؟">
        <x-input name="title" :value="$reminder->title" required autofocus />
    </x-field>

    <div class="grid gap-4 sm:grid-cols-2">
        <x-field name="remind_at" label="الميعاد">
            <x-input name="remind_at" type="datetime-local"
                     :value="optional($reminder->remind_at)->format('Y-m-d\TH:i')" required />
        </x-field>

        <x-field name="priority" label="الأولوية">
            <x-select name="priority" :options="\App\Models\Reminder::PRIORITIES" :selected="$reminder->priority ?? 'normal'" />
        </x-field>

        <x-field name="category_id" label="التصنيف">
            <x-select name="category_id" :options="$categories->pluck('name', 'id')->all()"
                      :selected="$reminder->category_id" placeholder="بدون تصنيف" />
        </x-field>

        <label class="flex items-center gap-2 self-end pb-2 text-sm text-stone-600">
            <input type="checkbox" name="is_done" value="1" @checked(old('is_done', $reminder->is_done))
                   class="h-4 w-4 rounded border-stone-300 text-brand-700 focus:ring-brand-600">
            خلصت
        </label>
    </div>

    <x-field name="notes" label="تفاصيل">
        <x-textarea name="notes" :value="$reminder->notes" rows="3" />
    </x-field>

    <div class="flex flex-wrap items-center gap-2">
        <button type="submit" class="btn-primary">{{ $editing ? 'حفظ التعديل' : 'احفظ التذكير' }}</button>
        <a href="{{ route('reminders.index') }}" class="btn-ghost">رجوع</a>
    </div>
</form>
