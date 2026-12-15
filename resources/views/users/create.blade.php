@extends('layouts.app')

@section('title', 'مستخدم جديد')

@section('content')
    <x-page-header title="مستخدم جديد" subtitle="الحساب بيبدأ عادي، وتقدر تخليه أدمن من نفس الشاشة." />

    <form method="POST" action="{{ route('users.store') }}" class="card space-y-4">
        @csrf

        @include('users._form', [
            'passwordLabel' => 'كلمة المرور',
            'passwordHint' => '٨ حروف على الأقل.',
        ])

        <div class="flex flex-wrap items-center gap-2">
            <button type="submit" class="btn-primary">حفظ</button>
            <a href="{{ route('users.index') }}" class="btn-ghost">إلغاء</a>
        </div>
    </form>
@endsection
