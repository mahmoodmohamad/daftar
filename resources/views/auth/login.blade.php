@extends('layouts.guest')

@section('title', 'دخول')

@section('content')
    <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
        @csrf

        <x-field name="email" label="البريد الإلكتروني">
            <x-input name="email" type="email" :value="old('email')" required autofocus autocomplete="username" />
        </x-field>

        <x-field name="password" label="كلمة المرور">
            <x-input name="password" type="password" required autocomplete="current-password" />
        </x-field>

        <label class="flex items-center gap-2 text-sm text-stone-600">
            <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-stone-300 text-brand-700 focus:ring-brand-600">
            افتكرني
        </label>

        <button type="submit" class="btn-primary w-full">دخول</button>
    </form>

    <p class="mt-4 text-center text-xs text-stone-500">
        دفتر بيشتغل بحساب واحد بس. لو مفيش حساب لسه،
        <a href="{{ route('register') }}" class="font-semibold text-brand-700 hover:underline">اعمل الحساب الأول</a>.
    </p>
@endsection
