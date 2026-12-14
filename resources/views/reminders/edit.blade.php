@extends('layouts.app')

@section('title', 'تعديل تذكير')

@section('content')
    <x-page-header title="تعديل تذكير" :subtitle="$reminder->title" />
    <x-card>@include('reminders._form')</x-card>

    <form method="POST" action="{{ route('reminders.destroy', $reminder) }}" class="mt-4"
          onsubmit="return confirm('حذف التذكير؟')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn-danger">حذف التذكير</button>
    </form>
@endsection
