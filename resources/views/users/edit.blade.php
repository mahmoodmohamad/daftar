@extends('layouts.app')

@section('title', 'تعديل مستخدم')

@section('content')
    <x-page-header title="تعديل مستخدم" :subtitle="$user->email" />

    <form method="POST" action="{{ route('users.update', $user) }}" class="card space-y-4">
        @csrf
        @method('PUT')

        @include('users._form', [
            'passwordLabel' => 'كلمة مرور جديدة',
            'passwordHint' => 'سيبها فاضية لو مش عايز تغيّرها.',
        ])

        <div class="flex flex-wrap items-center gap-2">
            <button type="submit" class="btn-primary">حفظ</button>
            <a href="{{ route('users.index') }}" class="btn-ghost">إلغاء</a>
        </div>
    </form>
@endsection
