@php($editing = $habit->exists)

<form method="POST"
      action="{{ $editing ? route('habits.update', $habit) : route('habits.store') }}"
      class="space-y-4">
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <x-field name="name" label="اسم العادة">
        <x-input name="name" :value="$habit->name" required autofocus placeholder="مثال: قراءة ٢٠ صفحة" />
    </x-field>

    <div class="grid gap-4 sm:grid-cols-2">
        <x-field name="target_per_week" label="كام مرة في الأسبوع">
            <x-input name="target_per_week" type="number" min="1" max="7" :value="$habit->target_per_week ?? 7" required />
        </x-field>

        <x-field name="color" label="اللون">
            <x-select name="color" :options="\App\Models\Category::COLORS" :selected="$habit->color ?? '#0f766e'" />
        </x-field>
    </div>

    <x-field name="description" label="وصف قصير">
        <x-input name="description" :value="$habit->description" />
    </x-field>

    <label class="flex items-center gap-2 text-sm text-stone-600">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $habit->is_active ?? true))
               class="h-4 w-4 rounded border-stone-300 text-brand-700 focus:ring-brand-600">
        العادة شغالة
    </label>

    <div class="flex flex-wrap items-center gap-2">
        <button type="submit" class="btn-primary">{{ $editing ? 'حفظ التعديل' : 'أضف العادة' }}</button>
        <a href="{{ route('habits.index') }}" class="btn-ghost">رجوع</a>
    </div>
</form>
