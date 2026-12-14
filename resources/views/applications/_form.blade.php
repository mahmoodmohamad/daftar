@php($editing = $application->exists)

<form method="POST"
      action="{{ $editing ? route('applications.update', $application) : route('applications.store') }}"
      class="space-y-4">
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <div class="grid gap-4 sm:grid-cols-2">
        <x-field name="company" label="الشركة">
            <x-input name="company" :value="$application->company" required autofocus />
        </x-field>

        <x-field name="role" label="الوظيفة">
            <x-input name="role" :value="$application->role" required />
        </x-field>

        <x-field name="status" label="الحالة">
            <x-select name="status" :options="\App\Models\JobApplication::STATUSES" :selected="$application->status ?? 'applied'" />
        </x-field>

        <x-field name="source" label="المصدر" hint="لينكدإن، وظفني، Mostaql…">
            <x-input name="source" :value="$application->source" />
        </x-field>

        <x-field name="applied_at" label="تاريخ التقديم">
            <x-input name="applied_at" type="date" :value="optional($application->applied_at)->toDateString()" />
        </x-field>

        <x-field name="follow_up_at" label="متابعة في">
            <x-input name="follow_up_at" type="date" :value="optional($application->follow_up_at)->toDateString()" />
        </x-field>

        <x-field name="salary_note" label="الراتب المتوقع">
            <x-input name="salary_note" :value="$application->salary_note" placeholder="مثال: 25k–30k" />
        </x-field>

        <x-field name="category_id" label="التصنيف">
            <x-select name="category_id" :options="$categories->pluck('name', 'id')->all()"
                      :selected="$application->category_id" placeholder="بدون تصنيف" />
        </x-field>
    </div>

    <x-field name="url" label="لينك الإعلان">
        <x-input name="url" :value="$application->url" placeholder="https://…" />
    </x-field>

    <x-field name="notes" label="ملاحظات">
        <x-textarea name="notes" :value="$application->notes" rows="3" />
    </x-field>

    <div class="flex flex-wrap items-center gap-2">
        <button type="submit" class="btn-primary">{{ $editing ? 'حفظ التعديل' : 'سجّل التقديم' }}</button>
        <a href="{{ route('applications.index') }}" class="btn-ghost">رجوع</a>
    </div>
</form>
