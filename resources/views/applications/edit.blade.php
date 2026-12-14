@extends('layouts.app')

@section('title', 'تعديل تقديم')

@section('content')
    <x-page-header title="تعديل تقديم" :subtitle="$application->company.' — '.$application->role" />
    <x-card>@include('applications._form')</x-card>

    <form method="POST" action="{{ route('applications.destroy', $application) }}" class="mt-4"
          onsubmit="return confirm('حذف التقديم؟')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn-danger">حذف التقديم</button>
    </form>
@endsection
