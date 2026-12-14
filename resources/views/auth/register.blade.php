@extends('layouts.guest')

@section('title', 'أول حساب')

@section('content')
    <p class="mb-4 rounded-xl bg-brand-50 px-3 py-2 text-xs text-brand-800">
        ده الحساب الوحيد اللي هيتعمل. بعده شاشة التسجيل هتقفل خالص.
    </p>

    <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
        @csrf

        <x-field name="name" label="الاسم">
            <x-input name="name" :value="old('name')" required autofocus />
        </x-field>

        <x-field name="email" label="البريد الإلكتروني">
            <x-input name="email" type="email" :value="old('email')" required autocomplete="username" />
        </x-field>

        <x-field name="password" label="كلمة المرور" hint="٨ حروف على الأقل.">
            <x-input name="password" type="password" required autocomplete="new-password" />
        </x-field>

        <x-field name="password_confirmation" label="تأكيد كلمة المرور">
            <x-input name="password_confirmation" type="password" required autocomplete="new-password" />
        </x-field>

        <button type="submit" class="btn-primary w-full">اعمل الحساب وابدأ</button>
    </form>
@endsection
