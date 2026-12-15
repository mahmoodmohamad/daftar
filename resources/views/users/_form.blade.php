<div class="grid gap-4 sm:grid-cols-2">
    <x-field name="name" label="الاسم">
        <x-input name="name" :value="$user->name" required />
    </x-field>

    <x-field name="email" label="البريد الإلكتروني">
        <x-input name="email" type="email" :value="$user->email" required />
    </x-field>

    <x-field name="role" label="الصلاحية" hint="الأدمن بيدير المستخدمين، والمستخدم بيغيّر كلمة سره بس.">
        <x-select name="role" :options="\App\Models\User::ROLES" :selected="$user->role" />
    </x-field>

    <x-field name="password" :label="$passwordLabel" :hint="$passwordHint">
        <x-input name="password" type="password" autocomplete="new-password" />
    </x-field>

    <x-field name="password_confirmation" label="تأكيد كلمة المرور">
        <x-input name="password_confirmation" type="password" autocomplete="new-password" />
    </x-field>
</div>
