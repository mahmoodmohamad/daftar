@extends('layouts.app')

@section('title', 'تعديل اشتراك')

@section('content')
    <x-page-header title="تعديل اشتراك" :subtitle="$subscription->name" />
    <x-card>@include('subscriptions._form')</x-card>

    <form method="POST" action="{{ route('subscriptions.destroy', $subscription) }}" class="mt-4"
          onsubmit="return confirm('حذف الاشتراك؟')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn-danger">حذف الاشتراك</button>
    </form>
@endsection
