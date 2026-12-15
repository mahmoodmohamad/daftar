@extends('layouts.app')

@section('title', 'الحساب')

@section('content')
    <x-page-header title="الحساب" subtitle="بياناتك وكلمة المرور." />

    <div class="grid gap-4 lg:grid-cols-2">
        <x-card title="بياناتك">
            <p class="text-sm font-semibold text-stone-800">{{ auth()->user()->name }}</p>
            <p class="mt-1 text-xs text-stone-500">{{ auth()->user()->email }}</p>
            <p class="mt-3 text-xs text-stone-500">
                الصلاحية:
                <span class="font-semibold text-stone-700">{{ auth()->user()->isAdmin() ? 'أدمن' : 'مستخدم' }}</span>
            </p>
        </x-card>

        <x-card title="تغيير كلمة المرور" subtitle="لازم تكتب كلمة المرور الحالية الأول.">
            <form method="POST" action="{{ route('account.password') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <x-field name="current_password" label="كلمة المرور الحالية">
                    <x-input name="current_password" type="password" autocomplete="current-password" required />
                </x-field>

                <x-field name="password" label="كلمة المرور الجديدة" hint="٨ حروف على الأقل.">
                    <x-input name="password" type="password" autocomplete="new-password" required />
                </x-field>

                <x-field name="password_confirmation" label="تأكيد كلمة المرور الجديدة">
                    <x-input name="password_confirmation" type="password" autocomplete="new-password" required />
                </x-field>

                <button type="submit" class="btn-primary">غيّر كلمة المرور</button>
            </form>
        </x-card>
    </div>
@endsection
